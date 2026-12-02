<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\InstructorCourseEditorSection;
use App\Models\InstructorBatch;
use App\Models\LearningModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_create_a_quiz(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor, ['lesson']);
        $prerequisiteTopic = $module->topics()->firstOrFail();

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.quizzes.store'), [
            'title' => 'Safety and Equipment Quiz',
            'learning_module_id' => $module->id,
            'passing_score' => 70,
            'requires_lessons' => '1',
            'prerequisite_topic_ids' => [$prerequisiteTopic->id],
            'questions_json' => json_encode([[
                'type' => 'multiple_choice',
                'prompt' => 'Which item is essential for safe bar service?',
                'options' => ['Jigger', 'Towel', 'Napkin'],
                'correct_answer' => 'Jigger',
            ]]),
        ]);

        $quiz = Quiz::firstOrFail();
        $response->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));
        $this->assertDatabaseHas('quizzes', [
            'user_id' => $instructor->id,
            'title' => 'Safety and Equipment Quiz',
            'learning_module_id' => $module->id,
            'requires_lessons' => true,
            'is_published' => false,
            'duration_minutes' => 0,
        ]);
        $this->assertDatabaseHas('quiz_questions', ['quiz_id' => $quiz->id, 'correct_answer' => 'Jigger']);
        $this->assertDatabaseHas('quiz_prerequisites', [
            'quiz_id' => $quiz->id,
            'learning_module_topic_id' => $prerequisiteTopic->id,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'quiz_created',
            'subject_type' => $quiz->getMorphClass(),
            'subject_id' => $quiz->id,
        ]);
        $this->actingAs($instructor)
            ->get(route('dashboard.instructor.quizzes.manage', $quiz))
            ->assertOk()
            ->assertSee('Questions (1)')
            ->assertSee('Add a question')
            ->assertSee('Answer choices (enter A-D)')
            ->assertSee('Choice A')
            ->assertSee('Choice D')
            ->assertDontSee('minutes');

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Quiz builder')
            ->assertSee('Attempts allowed')
            ->assertSee('value="0"', false)
            ->assertSee('Unlimited')
            ->assertSee('Other accepted answers (comma separated)')
            ->assertSee('Linked lesson (shown in the student review list)')
            ->assertSee('Lessons/topics required before this quiz')
            ->assertSee('id="addQuizQuestion" aria-controls="quizQuestionList"', false)
            ->assertSee('id="quizQuestionStatus" role="status"', false)
            ->assertSee('newQuestionPrompt.focus();', false)
            ->assertDontSee('id="quizDuration"', false)
            ->assertDontSee("moduleFile.addEventListener('change', showSelectedFile);", false)
            ->assertSee("moduleFile.addEventListener('change', function ()", false)
            ->assertSee('Lesson 1');
    }

    public function test_quiz_builder_persists_rules_accepted_answers_and_linked_lesson(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor, ['lesson']);
        $lesson = $module->topics()->firstOrFail();

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.store'), [
                'title' => 'Workplace Etiquette',
                'learning_module_id' => $module->id,
                'duration_minutes' => 20,
                'passing_score' => 75,
                'attempt_limit' => 3,
                'requires_lessons' => '0',
                'questions_json' => json_encode([[
                    'type' => 'identification',
                    'prompt' => 'Arriving at work at the agreed time is called being?',
                    'correct_answer' => 'Punctual',
                    'accepted_answers' => ['On time'],
                    'linked_topic_id' => $lesson->id,
                ]]),
            ])
            ->assertRedirect();

        $quiz = Quiz::firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $this->assertSame(75, $quiz->passing_score);
        $this->assertSame(3, $quiz->attempt_limit);
        $this->assertSame(['On time'], $question->accepted_answers);
        $this->assertSame($lesson->id, $question->linked_topic_id);

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect();

        $this->actingAs($student)
            ->postJson(route('dashboard.student.topics.open', $lesson))
            ->assertOk();

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('Maximum attempts: 3')
            ->assertDontSee('minutes');

        $this->postJson(route('dashboard.student.quizzes.submit', $quiz), [
            'answers' => ['on TIME '],
        ])
            ->assertOk()
            ->assertJsonPath('review.0.is_correct', true)
            ->assertJsonPath('review.0.linked_lesson', $lesson->title)
            ->assertJsonPath('attempt_limit', 3);

        foreach (range(2, 3) as $attemptNumber) {
            QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => $student->id,
                'total_questions' => 1,
                'correct_answers' => 0,
                'percentage' => 0,
                'passed' => false,
                'submitted_at' => now()->addSeconds($attemptNumber),
                'answers' => [[
                    'question_id' => $question->id,
                    'answer' => '',
                    'is_correct' => false,
                ]],
            ]);
        }

        $this->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertRedirect(route('dashboard.student') . '#quizzes');
        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('You have used all 3 attempts for this quiz.');
    }

    public function test_instructor_cannot_select_a_prerequisite_from_another_module(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor, ['lesson']);
        $otherModule = $this->createLearningModule($otherInstructor, ['lesson']);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.store'), [
                'title' => 'Invalid Prerequisite Quiz',
                'learning_module_id' => $module->id,
                'duration_minutes' => 15,
                'passing_score' => 70,
                'requires_lessons' => '1',
                'prerequisite_topic_ids' => [$otherModule->topics()->firstOrFail()->id],
                'questions_json' => json_encode([[
                    'type' => 'identification',
                    'prompt' => 'Name a tool',
                    'correct_answer' => 'Jigger',
                ]]),
            ])
            ->assertSessionHasErrors('prerequisite_topic_ids');

        $this->assertDatabaseCount('quizzes', 0);
    }

    public function test_quiz_creation_requires_valid_fields(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.quizzes.store'), [
            'title' => 'Incomplete Quiz',
            'learning_module_id' => 999,
            'passing_score' => 101,
            'questions_json' => '[]',
        ]);

        $response->assertSessionHasErrors([
            'learning_module_id',
            'passing_score',
        ]);
        $this->assertDatabaseCount('quizzes', 0);
    }

    public function test_instructor_can_lock_and_unlock_owned_quiz(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'title' => 'Safety Quiz',
            'module' => 'm1',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Which item is essential?',
        ]);

        $response = $this->actingAs($instructor)->patch(route('dashboard.instructor.quizzes.lock', $quiz));

        $response->assertRedirect(route('dashboard.instructor') . '#quiz-access');
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_locked' => true]);

        $this->actingAs($instructor)->patch(route('dashboard.instructor.quizzes.lock', $quiz));
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_locked' => false]);
    }

    public function test_instructor_can_delete_owned_quiz_and_its_attempts(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor, ['lesson']);
        $quiz = $this->createQuiz($instructor, $module, 'Delete Me', false, true);
        $question = $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');
        $quiz->prerequisites()->sync([$module->topics()->firstOrFail()->id]);
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'percentage' => 100,
            'passed' => true,
            'submitted_at' => now(),
        ]);

        $this->actingAs($otherInstructor)
            ->delete(route('dashboard.instructor.quizzes.destroy', $quiz))
            ->assertForbidden();

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.quizzes.destroy', $quiz))
            ->assertRedirect(route('dashboard.instructor') . '#quiz-access')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
        $this->assertDatabaseMissing('quiz_questions', ['id' => $question->id]);
        $this->assertDatabaseMissing('quiz_attempts', ['quiz_id' => $quiz->id]);
        $this->assertDatabaseMissing('quiz_prerequisites', ['quiz_id' => $quiz->id]);
    }

    public function test_draft_quiz_is_hidden_from_students_and_cannot_be_opened(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Private Draft', false, false);
        $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertDontSee('Private Draft');

        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertNotFound();
    }

    public function test_quiz_cannot_be_published_without_questions(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Empty Quiz');

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz))
            ->assertSessionHasErrors('publish');

        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_published' => false]);
    }

    public function test_instructor_can_add_questions_and_publish_quiz(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Bar Basics', false);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.questions.store', $quiz), [
                'type' => 'multiple_choice',
                'prompt' => 'How many ml are in a standard 1 oz pour?',
                'options' => ['15 ml', '30 ml', '45 ml', '60 ml'],
                'correct_answer' => '30 ml',
            ])
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_published' => true]);
        $this->assertSame(['15 ml', '30 ml', '45 ml', '60 ml'], $quiz->questions()->firstOrFail()->options);
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('A.')
            ->assertSee('B.')
            ->assertSee('C.')
            ->assertSee('D.');
        $this->assertDatabaseHas('activity_logs', ['action' => 'quiz_question_added', 'subject_id' => $quiz->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'quiz_published', 'subject_id' => $quiz->id]);

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_published' => false]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'quiz_unpublished', 'subject_id' => $quiz->id]);
    }

    public function test_quiz_stays_locked_until_selected_prerequisite_is_completed(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor, ['lesson', 'video', 'lesson']);
        $quiz = $this->createQuiz($instructor, $module, 'Module Assessment', true, true);
        $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');
        $topics = $module->topics()->get();
        $quiz->prerequisites()->sync([$topics[0]->id]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Locked: finish lesson first — Lesson 1')
            ->assertDontSee('Locked: finish lesson first — Lesson 2');

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertForbidden();

        $this->postJson(route('dashboard.student.topics.complete', $topics[0]))
            ->assertStatus(409);

        $this->postJson(route('dashboard.student.topics.open', $topics[0]))
            ->assertOk();
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertForbidden();

        $this->postJson(route('dashboard.student.topics.complete', $topics[0]))
            ->assertOk()
            ->assertJson(['completed' => true]);
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertForbidden();

        foreach ([$topics[1], $topics[2]] as $topic) {
            $this->postJson(route('dashboard.student.topics.open', $topic))->assertOk();
        }

        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertOk();

        $this->assertDatabaseHas('student_topic_progress', [
            'student_id' => $student->id,
            'learning_module_topic_id' => $topics[0]->id,
        ]);
        $this->assertNotNull(\Illuminate\Support\Facades\DB::table('student_topic_progress')
            ->where('student_id', $student->id)
            ->where('learning_module_topic_id', $topics[0]->id)
            ->value('completed_at'));
        $this->assertDatabaseHas('student_topic_progress', [
            'student_id' => $student->id,
            'learning_module_topic_id' => $topics[1]->id,
        ]);
    }

    public function test_student_cannot_access_or_submit_a_quiz_until_every_course_topic_is_opened(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor, ['lesson', 'video']);
        $quiz = $this->createQuiz($instructor, $module, 'Course Assessment', false, true);
        $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');
        $topics = $module->topics()->get();

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Open all topics first')
            ->assertSee('Locked: open every topic in this course before starting this quiz.')
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));

        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertForbidden();
        $this->postJson(route('dashboard.student.quizzes.submit', $quiz), ['answers' => ['Jigger']])
            ->assertForbidden();

        $this->postJson(route('dashboard.student.topics.open', $topics[0]))->assertOk();
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertForbidden();

        $this->postJson(route('dashboard.student.topics.open', $topics[1]))->assertOk();
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertOk();
        $this->postJson(route('dashboard.student.quizzes.submit', $quiz), ['answers' => ['Jigger']])
            ->assertOk()
            ->assertJsonPath('percentage', 100);
    }

    public function test_quiz_prompts_do_not_repeat_question_numbers(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Prompt Test', false, true);
        $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');
        $this->createQuestion($quiz, 'identification', 'Name a glass', null, 'Highball', 2);

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('<p class="quiz-question">Name a tool</p>', false)
            ->assertSee('<p class="quiz-question">Name a glass</p>', false)
            ->assertSee('Question <span id="currentQuestion">1</span> of 2', false)
            ->assertDontSee('<p class="quiz-question">Question 1.', false);
    }

    public function test_student_quiz_questions_are_shuffled_and_graded_by_question_id(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Shuffled Quiz', false, true);
        $firstQuestion = $this->createQuestion($quiz, 'identification', 'First question', null, 'First answer', 1);
        $secondQuestion = $this->createQuestion($quiz, 'identification', 'Second question', null, 'Second answer', 2);
        $thirdQuestion = $this->createQuestion($quiz, 'identification', 'Third question', null, 'Third answer', 3);

        $response = $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk();
        $displayedQuestions = $response->viewData('questions');
        $displayedIds = $displayedQuestions->modelKeys();

        $this->assertNotSame(
            [$firstQuestion->id, $secondQuestion->id, $thirdQuestion->id],
            $displayedIds,
        );

        $correctAnswers = collect([
            $firstQuestion->id => 'First answer',
            $secondQuestion->id => 'Second answer',
            $thirdQuestion->id => 'Third answer',
        ]);
        $answers = collect($displayedIds)->map(fn ($questionId) => [
            'question_id' => $questionId,
            'answer' => $correctAnswers->get($questionId),
        ])->all();

        $this->postJson(route('dashboard.student.quizzes.submit', $quiz), ['answers' => $answers])
            ->assertOk()
            ->assertJsonPath('score', 3)
            ->assertJsonPath('percentage', 100);
    }

    public function test_student_quiz_views_reflect_opened_topics_and_required_completion(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor, ['lesson', 'video']);
        $quiz = $this->createQuiz($instructor, $module, 'Required Lesson Quiz', true, true);
        $this->createQuestion($quiz, 'identification', 'Name a tool', null, 'Jigger');
        $lockedQuiz = $this->createQuiz($instructor, $module, 'Instructor Locked Quiz', false, true);
        $lockedQuiz->update(['is_locked' => true]);
        $this->createQuestion($lockedQuiz, 'identification', 'Name another tool', null, 'Shaker');
        $topics = $module->topics()->get();
        $quiz->prerequisites()->sync([$topics[0]->id]);

        $this->actingAs($student);
        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('data-live-quiz-key="catalog-'.$module->id.'-'.$quiz->id.'"', false)
            ->assertSee('data-live-quiz-key="lesson-'.$module->id.'-'.$quiz->id.'"', false)
            ->assertSee('data-live-quiz-key="tab-'.$module->id.'-'.$quiz->id.'"', false)
            ->assertSee('data-live-quiz-key="card-'.$quiz->id.'"', false)
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));

        $this->postJson(route('dashboard.student.topics.open', $topics[0]))->assertOk();
        $this->postJson(route('dashboard.student.topics.open', $topics[1]))->assertOk();
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertForbidden();
        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Locked: finish lesson first')
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));

        $this->postJson(route('dashboard.student.topics.complete', $topics[0]))->assertOk();
        $this->get(route('dashboard.student.quizzes.take', $quiz))->assertOk();
        $response = $this->get(route('dashboard.student'))->assertOk()
            ->assertSee(route('dashboard.student.quizzes.take', $quiz))
            ->assertDontSee(route('dashboard.student.quizzes.take', $lockedQuiz))
            ->assertDontSee('data-live-quiz-key="hint-'.$module->id.'"', false);
        $document = new \DOMDocument;
        $previousErrorSetting = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);
        $this->assertTrue($loaded);
        $xpath = new \DOMXPath($document);
        foreach (['catalog-'.$module->id.'-'.$quiz->id, 'lesson-'.$module->id.'-'.$quiz->id, 'tab-'.$module->id.'-'.$quiz->id, 'card-'.$quiz->id] as $key) {
            $this->assertSame(1, $xpath->query('//*[@data-live-quiz-key="'.$key.'"]/descendant-or-self::a[@href="'.route('dashboard.student.quizzes.take', $quiz).'"]')->length);
        }
    }

    public function test_published_quiz_question_management_demotes_empty_quiz_to_draft(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Manage Me', true, false);
        $question = $this->createQuestion($quiz, 'multiple_choice', 'Which tool?', ['Jigger', 'Shaker'], 'Jigger');

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.quizzes.questions.destroy', [$quiz, $question]))
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));

        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id, 'is_published' => false]);
        $this->assertDatabaseMissing('quiz_questions', ['id' => $question->id]);
    }

    public function test_quiz_manager_rejects_other_instructors(): void
    {
        $owner = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($owner);
        $quiz = $this->createQuiz($owner, $module, 'Owner Quiz');

        $this->actingAs($otherInstructor)
            ->get(route('dashboard.instructor.quizzes.manage', $quiz))
            ->assertForbidden();
    }

    public function test_instructor_can_create_multiple_numbered_questions(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.quizzes.store'), [
            'title' => 'Bar Tools Quiz',
            'learning_module_id' => $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'requires_lessons' => '0',
            'questions_json' => json_encode([
                [
                    'type' => 'multiple_choice',
                    'prompt' => 'Which tool measures spirits?',
                    'options' => ['Shaker', 'Jigger', 'Strainer', 'Spoon'],
                    'correct_answer' => 'Jigger',
                ],
                [
                    'type' => 'identification',
                    'prompt' => 'Which tool mixes a drink?',
                    'options' => null,
                    'correct_answer' => 'Bar spoon',
                ],
            ]),
        ]);

        $quiz = Quiz::firstOrFail();
        $response->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));
        $this->assertDatabaseCount('quizzes', 1);
        $this->assertDatabaseCount('quiz_questions', 2);
        $this->assertDatabaseHas('quiz_questions', ['quiz_id' => $quiz->id, 'sort_order' => 1, 'correct_answer' => 'Jigger']);
        $this->assertDatabaseHas('quiz_questions', ['quiz_id' => $quiz->id, 'sort_order' => 2, 'correct_answer' => 'Bar spoon']);
    }

    public function test_instructor_cannot_lock_another_instructors_quiz(): void
    {
        $owner = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $quiz = Quiz::create([
            'user_id' => $owner->id,
            'title' => 'Safety Quiz',
            'module' => 'm1',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Which item is essential?',
        ]);

        $this->actingAs($otherInstructor)
            ->patch(route('dashboard.instructor.quizzes.lock', $quiz))
            ->assertForbidden();
    }

    public function test_identification_questions_are_created_and_graded_as_text(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $deadline = now()->addDays(2)->startOfMinute();

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.store'), [
                'title' => 'Bar Tools Quiz',
                'learning_module_id' => $module->id,
                'duration_minutes' => 15,
                'passing_score' => 70,
                'requires_lessons' => '0',
                'questions_json' => json_encode([[
                    'type' => 'identification',
                    'prompt' => 'What tool measures spirits?',
                    'options' => null,
                    'correct_answer' => 'Jigger',
                ]]),
                'deadline_at' => $deadline->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', Quiz::first()));

        $quiz = Quiz::firstOrFail();
        $this->assertSame('Jigger', $quiz->questions()->firstOrFail()->correct_answer);
        $this->assertSame($deadline->format('Y-m-d H:i:s'), $quiz->deadline_at->format('Y-m-d H:i:s'));

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Add question')
            ->assertSee('Multiple choice')
            ->assertSee('Identification')
            ->assertSee('Create draft quiz');

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertNotFound();

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('type="text"', false)
            ->assertSee('Submit by ' . $deadline->format('M d, Y g:i A'));

        $this->actingAs($student)
            ->postJson(route('dashboard.student.quizzes.submit', $quiz), [
                'answers' => ['jIgGeR'],
            ])
            ->assertOk()
            ->assertJson([
                'score' => 1,
                'total' => 1,
                'percentage' => 100,
                'passed' => true,
            ]);
    }

    public function test_identification_answers_are_automatically_graded_without_instructor_acceptance(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $correctStudent = User::factory()->create(['role' => 'student']);
        $incorrectStudent = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Bar Tools Quiz', false, true);
        $this->createQuestion($quiz, 'identification', 'What tool measures spirits?', null, 'Jigger');
        $this->createQuestion($quiz, 'multiple_choice', 'Which tool opens bottles?', ['Bottle opener', 'Bar spoon'], 'Bottle opener', 2);
        $batch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Batch A',
        ]);
        $batch->students()->attach([$correctStudent->id, $incorrectStudent->id]);

        $this->actingAs($correctStudent)
            ->postJson(route('dashboard.student.quizzes.submit', $quiz), [
                'answers' => [' jIgGeR ', 'Bottle opener'],
            ])
            ->assertOk()
            ->assertJson(['score' => 2, 'passed' => true]);
        $this->actingAs($incorrectStudent)
            ->postJson(route('dashboard.student.quizzes.submit', $quiz), [
                'answers' => ['Measuring cup', 'Bar spoon'],
            ])
            ->assertOk()
            ->assertJson(['score' => 0, 'passed' => false]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Measuring cup')
            ->assertSee('Student answer')
            ->assertSee('Correct answer')
            ->assertSee('Jigger')
            ->assertSee('Which tool opens bottles?')
            ->assertSee('Bottle opener')
            ->assertSee('Attempt 1')
            ->assertDontSee('Accept &amp; re-grade')
            ->assertDontSee('Accept this response and re-grade');
    }

    public function test_student_quiz_answers_are_collapsed_per_student_by_default(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Workplace Quiz');
        $question = $this->createQuestion($quiz, 'identification', 'What is arriving on time called?', null, 'Punctual');
        $batch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Batch A',
        ]);
        $batch->students()->attach($student);
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_questions' => 1,
            'correct_answers' => 0,
            'percentage' => 0,
            'passed' => false,
            'submitted_at' => now(),
            'answers' => [[
                'question_id' => $question->id,
                'answer' => 'On time',
                'is_correct' => false,
            ]],
        ]);

        $response = $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Show quiz details')
            ->assertSee('data-toggle-progress-answers="' . $batch->id . '-' . $student->id . '"', false)
            ->assertSee('id="progress-answers-' . $batch->id . '-' . $student->id . '"', false)
            ->assertSee('What is arriving on time called?');
        $this->assertMatchesRegularExpression(
            '/id="progress-answers-' . $batch->id . '-' . $student->id . '"\s+hidden/',
            $response->getContent(),
        );
    }

    public function test_instructor_batch_progress_lists_are_kept_separate(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $firstStudent = User::factory()->create(['role' => 'student', 'name' => 'First Batch Student']);
        $secondStudent = User::factory()->create(['role' => 'student', 'name' => 'Second Batch Student']);
        $firstBatch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Batch 1',
        ]);
        $secondBatch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Batch 2',
        ]);
        $firstBatch->students()->attach($firstStudent);
        $secondBatch->students()->attach($secondStudent);

        $response = $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee("otherButton.setAttribute('aria-expanded', 'false')", false);

        $html = $response->getContent();
        preg_match('/data-progress-batch="' . $firstBatch->id . '" hidden>(.*?)<\\/section>/s', $html, $firstBatchDetail);
        preg_match('/data-progress-batch="' . $secondBatch->id . '" hidden>(.*?)<\\/section>/s', $html, $secondBatchDetail);

        $this->assertNotEmpty($firstBatchDetail);
        $this->assertNotEmpty($secondBatchDetail);
        $this->assertStringContainsString('First Batch Student', $firstBatchDetail[1]);
        $this->assertStringNotContainsString('Second Batch Student', $firstBatchDetail[1]);
        $this->assertStringContainsString('Second Batch Student', $secondBatchDetail[1]);
        $this->assertStringNotContainsString('First Batch Student', $secondBatchDetail[1]);
    }

    public function test_quiz_deadline_must_be_in_the_future(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.store'), [
                'title' => 'Past Deadline Quiz',
                'learning_module_id' => $module->id,
                'duration_minutes' => 15,
                'passing_score' => 70,
                'requires_lessons' => '0',
                'questions_json' => json_encode([[
                    'type' => 'identification',
                    'prompt' => 'What tool measures spirits?',
                    'correct_answer' => 'Jigger',
                ]]),
                'deadline_at' => now()->subMinute()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors('deadline_at');

        $this->assertDatabaseCount('quizzes', 0);
    }

    public function test_instructor_can_reopen_a_quiz_after_its_deadline(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Expired Safety Quiz', false, true);
        $quiz->update(['deadline_at' => now()->subMinute()]);
        $this->createQuestion($quiz, 'identification', 'What should you wear?', null, 'Apron');

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertNotFound();

        $this->actingAs($otherInstructor)
            ->patch(route('dashboard.instructor.quizzes.deadline', $quiz), [
                'deadline_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertForbidden();

        $newDeadline = now()->addDay()->startOfMinute();
        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.deadline', $quiz), [
                'deadline_at' => $newDeadline->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));

        $this->assertEquals(
            $newDeadline->format('Y-m-d H:i:s'),
            $quiz->fresh()->deadline_at->format('Y-m-d H:i:s'),
        );

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk();

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.deadline', $quiz), [
                'deadline_at' => '',
            ])
            ->assertRedirect(route('dashboard.instructor.quizzes.manage', $quiz));

        $this->assertNull($quiz->fresh()->deadline_at);
    }

    public function test_questions_are_final_after_a_student_attempts_the_quiz(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Finalized Quiz', false, true);
        $question = $this->createQuestion($quiz, 'identification', 'Original question?', null, 'Original');
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'percentage' => 100,
            'passed' => true,
            'submitted_at' => now(),
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor.quizzes.manage', $quiz))
            ->assertOk()
            ->assertDontSee('Add a question')
            ->assertSee('Questions cannot be changed because students have already taken this quiz.', false);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.questions.store', $quiz), [
                'type' => 'identification',
                'prompt' => 'New question?',
                'correct_answer' => 'New',
            ])
            ->assertForbidden();

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.quizzes.questions.destroy', [$quiz, $question]))
            ->assertForbidden();

        $this->assertDatabaseCount('quiz_questions', 1);
    }

    public function test_questions_are_final_after_a_quiz_is_published(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Published Quiz', false, true);
        $question = $this->createQuestion($quiz, 'identification', 'Original question?', null, 'Original');

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor.quizzes.manage', $quiz))
            ->assertOk()
            ->assertDontSee('Add a question')
            ->assertSee('Questions cannot be changed after a quiz is published.', false);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.questions.store', $quiz), [
                'type' => 'identification',
                'prompt' => 'New question?',
                'correct_answer' => 'New',
            ])
            ->assertForbidden();

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.quizzes.questions.destroy', [$quiz, $question]))
            ->assertForbidden();

        $this->assertDatabaseCount('quiz_questions', 1);
    }

    public function test_student_quiz_score_is_saved_and_shown_to_the_quiz_instructor(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => false,
            'is_published' => true,
            'title' => 'Bar Tools Quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Bar Tools Quiz',
        ]);
        $this->createQuestion($quiz, 'multiple_choice', 'Which tool measures spirits?', ['Jigger', 'Shaker'], 'Jigger', 1);
        $this->createQuestion($quiz, 'multiple_choice', 'Which tool mixes a drink?', ['Bar spoon', 'Jigger'], 'Bar spoon', 2);

        $response = $this->actingAs($student)->postJson(
            route('dashboard.student.quizzes.submit', $quiz),
            ['answers' => ['Jigger', 'Jigger']],
        );

        $response->assertOk()->assertJson([
            'score' => 1,
            'total' => 2,
            'percentage' => 50,
            'passed' => false,
            'passing_score' => 70,
            'attempt_number' => 1,
            'review' => [
                ['prompt' => 'Which tool measures spirits?', 'answer' => 'Jigger', 'correct_answer' => 'Jigger', 'is_correct' => true],
                ['prompt' => 'Which tool mixes a drink?', 'answer' => 'Jigger', 'correct_answer' => 'Bar spoon', 'is_correct' => false],
            ],
        ]);
        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'correct_answers' => 1,
            'percentage' => 50,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'quiz_submitted',
            'subject_id' => $quiz->id,
        ]);

        $batch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Batch 1',
        ]);
        $batch->students()->attach($student);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('50% · Not passed');
    }

    public function test_student_can_retake_published_quiz_and_dashboard_shows_latest_score(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Retake Quiz', false, true);
        $this->createQuestion($quiz, 'identification', 'Name the measuring tool', null, 'Jigger');

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('quizResultRing', false)
            ->assertSee('quizResultQuestions', false)
            ->assertSee('data-review-filter="incorrect"', false)
            ->assertSee('body:has(.quiz-page) .navbar', false)
            ->assertSee('body:has(.quiz-page) footer', false)
            ->assertSee('Attempt')
            ->assertSee('Maximum attempts: 5')
            ->assertDontSee('minutes')
            ->assertDontSee("history.pushState({ quizInProgress: true }, '', quizUrl)", false)
            ->assertDontSee("window.addEventListener('popstate'", false)
            ->assertSee("['a', 'c', 'v', 'x'].includes(event.key.toLowerCase())", false);

        $endpoint = route('dashboard.student.quizzes.submit', $quiz);
        $this->postJson($endpoint, ['answers' => ['wrong']])
            ->assertJson(['percentage' => 0, 'attempt_number' => 1]);
        $this->postJson($endpoint, ['answers' => [' JIGGER ']])
            ->assertJson(['percentage' => 100, 'attempt_number' => 2, 'can_retake' => false]);
        $this->postJson($endpoint, ['answers' => ['wrong']])
            ->assertJson(['attempt_number' => 3]);
        $this->postJson($endpoint, ['answers' => ['wrong']])
            ->assertJson(['attempt_number' => 4]);
        $this->postJson($endpoint, ['answers' => [' JIGGER ']])
            ->assertJson(['attempt_number' => 5]);

        $this->postJson($endpoint, ['answers' => [' JIGGER ']])
            ->assertForbidden();
        $this->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertRedirect(route('dashboard.student') . '#quizzes');
        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('You have used all 5 attempts for this quiz.');
        $this->assertDatabaseCount('quiz_attempts', 5);
        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Latest score: 100%')
            ->assertSee('Attempts used: 5 of 5')
            ->assertDontSee('<p class="text-success">Done · Passed</p>', false)
            ->assertSee('<span class="badge bg-success">Done · Passed</span>', false)
            ->assertSee('Done · Passed')
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));
    }

    public function test_unlimited_quiz_accepts_the_highest_score_and_completes_after_passing(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.quizzes.store'), [
                'title' => 'Unlimited Practice Quiz',
                'learning_module_id' => $module->id,
                'passing_score' => 70,
                'attempt_limit' => 0,
                'requires_lessons' => '0',
                'questions_json' => json_encode([[
                    'type' => 'identification',
                    'prompt' => 'Name the measuring tool',
                    'correct_answer' => 'Jigger',
                ], [
                    'type' => 'identification',
                    'prompt' => 'Name the mixing tool',
                    'correct_answer' => 'Shaker',
                ]]),
            ])
            ->assertRedirect();

        $quiz = Quiz::firstOrFail();
        $this->assertSame(0, $quiz->attempt_limit);
        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.quizzes.publish', $quiz))
            ->assertRedirect();

        $this->actingAs($student)
            ->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertOk()
            ->assertSee('Maximum attempts: Unlimited');

        $endpoint = route('dashboard.student.quizzes.submit', $quiz);
        $this->postJson($endpoint, ['answers' => ['Jigger', 'wrong']])
            ->assertOk()
            ->assertJsonPath('attempt_number', 1)
            ->assertJsonPath('attempt_limit', 0)
            ->assertJsonPath('can_retake', true);

        $this->postJson($endpoint, ['answers' => ['wrong', 'wrong']])
            ->assertOk()
            ->assertJsonPath('attempt_number', 2)
            ->assertJsonPath('percentage', 0);

        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Highest score: 50%')
            ->assertSee('Attempts used: 2 of Unlimited')
            ->assertSee(route('dashboard.student.quizzes.take', $quiz));

        $this->postJson($endpoint, ['answers' => ['Jigger', 'Shaker']])
            ->assertOk()
            ->assertJsonPath('attempt_number', 3)
            ->assertJsonPath('percentage', 100)
            ->assertJsonPath('can_retake', false);

        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Highest score: 100%')
            ->assertSee('Done · Passed')
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));
        $this->get(route('dashboard.student.quizzes.take', $quiz))
            ->assertRedirect(route('dashboard.student') . '#quizzes');
        $this->postJson($endpoint, ['answers' => ['Jigger']])
            ->assertForbidden();
        $this->assertDatabaseCount('quiz_attempts', 3);

        $batch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Unlimited Quiz Batch',
        ]);
        $batch->students()->attach($student);
        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Highest: 100%');
    }

    public function test_student_sees_not_passed_after_using_all_quiz_attempts(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = $this->createLearningModule($instructor);
        $quiz = $this->createQuiz($instructor, $module, 'Final Service Quiz', false, true);

        foreach (range(1, 5) as $attemptNumber) {
            QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => $student->id,
                'total_questions' => 1,
                'correct_answers' => 0,
                'percentage' => 0,
                'passed' => false,
                'submitted_at' => now()->addSeconds($attemptNumber),
            ]);
        }

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Not passed after 5 attempts.')
            ->assertSee('Attempts used: 5 of 5')
            ->assertSee('class="badge bg-danger">Not passed</span>', false)
            ->assertSee('>Not passed</span>', false)
            ->assertDontSee(route('dashboard.student.quizzes.take', $quiz));
    }

    public function test_student_grades_screen_only_shows_their_own_quiz_attempts(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $anotherStudent = User::factory()->create(['role' => 'student']);
        $ownQuiz = Quiz::create([
            'user_id' => $instructor->id,
            'title' => 'My Results Quiz',
            'module' => 'm1',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Which tool measures spirits?',
        ]);
        $otherQuiz = Quiz::create([
            'user_id' => $instructor->id,
            'title' => 'Another Student Quiz',
            'module' => 'm1',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Which tool mixes a drink?',
        ]);

        QuizAttempt::create([
            'quiz_id' => $ownQuiz->id,
            'student_id' => $student->id,
            'total_questions' => 4,
            'correct_answers' => 3,
            'percentage' => 75,
            'passed' => true,
            'submitted_at' => now(),
        ]);
        QuizAttempt::create([
            'quiz_id' => $otherQuiz->id,
            'student_id' => $anotherStudent->id,
            'total_questions' => 4,
            'correct_answers' => 1,
            'percentage' => 25,
            'passed' => false,
            'submitted_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Quiz grades')
            ->assertSee('My Results Quiz')
            ->assertSee('75%')
            ->assertDontSee('1/4 correct')
            ->assertDontSee('25% · Not passed');
    }

    public function test_student_my_courses_shows_published_instructor_quizzes_under_their_competency(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $qualification = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 0,
        ]);
        $module = $this->createLearningModule($instructor);
        $module->update([
            'instructor_course_editor_section_id' => $qualification->id,
            'competency_key' => 'prepare-dining-area',
            'type' => 'COMPETENCY',
        ]);

        $publishedQuiz = $this->createQuiz($instructor, $module, 'Dining Room Service Quiz', false, true);
        $this->createQuestion($publishedQuiz, 'identification', 'What is the first step?', null, 'Prepare');
        $this->createQuiz($instructor, $module, 'Instructor Draft Quiz');
        QuizAttempt::create([
            'quiz_id' => $publishedQuiz->id,
            'student_id' => $student->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'percentage' => 100,
            'passed' => true,
            'submitted_at' => now(),
        ]);
        QuizAttempt::create([
            'quiz_id' => $publishedQuiz->id,
            'student_id' => $student->id,
            'total_questions' => 1,
            'correct_answers' => 0,
            'percentage' => 0,
            'passed' => false,
            'submitted_at' => now()->addSecond(),
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('data-course-editor-quiz="' . $publishedQuiz->id . '"', false)
            ->assertSee('Quiz · Dining Room Service Quiz', false)
            ->assertSee('1 question')
            ->assertSee('class="student-course-editor-item-status ">Not passed</span>', false)
            ->assertDontSee('Done · Passed')
            ->assertDontSee('Not passed after')
            ->assertSee('Latest score 0%')
            ->assertSee(route('dashboard.student.quizzes.take', $publishedQuiz))
            ->assertSee('>Retake</a>', false)
            ->assertDontSee('Instructor Draft Quiz');
    }

    private function createLearningModule(User $instructor, array $topicTypes = []): LearningModule
    {
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bartending Basics',
            'type' => 'beginner',
            'description' => 'Test module',
            'file_path' => 'modules/bartending-basics.pdf',
            'original_filename' => 'bartending-basics.pdf',
            'is_locked' => false,
        ]);

        foreach ($topicTypes as $index => $type) {
            $module->topics()->create([
                'title' => 'Lesson ' . ($index + 1),
                'type' => $type,
                'sort_order' => $index + 1,
            ]);
        }

        return $module;
    }

    private function createQuiz(
        User $instructor,
        LearningModule $module,
        string $title,
        bool $requiresLessons = true,
        bool $published = false,
    ): Quiz {
        return Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => $requiresLessons,
            'is_published' => $published,
            'title' => $title,
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => $title,
        ]);
    }

    private function createQuestion(
        Quiz $quiz,
        string $type,
        string $prompt,
        ?array $options,
        string $correctAnswer,
        int $order = 1,
    ) {
        return $quiz->questions()->create([
            'type' => $type,
            'prompt' => $prompt,
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'sort_order' => $order,
        ]);
    }
}
