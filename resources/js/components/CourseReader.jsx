import { useMemo, useState } from 'react';

const sidebarItems = [
    { label: 'Dashboard', icon: '⌂' },
    { label: 'My Modules', icon: '▤', active: true },
    { label: 'Video Tutorials', icon: '▶' },
    { label: 'Quizzes', icon: '✓' },
    { label: 'Calendar', icon: '□' },
    { label: 'Profile', icon: '○' },
];

const initialModules = [
    {
        id: 'module-1',
        title: 'Module 1: Introduction to Bartending',
        lessons: [
            { id: 'lesson-1', title: 'Getting started with bar tools', type: 'Video tutorial', icon: '▶', completed: true },
            { id: 'lesson-2', title: 'Overview of basic bar tools', type: 'Quiz', icon: '✓', completed: true },
            { id: 'lesson-3', title: 'Workplace safety and bar setup', type: 'Module lesson', icon: '▤', completed: false },
        ],
    },
    {
        id: 'module-2',
        title: 'Module 2: Cocktail Preparation',
        lessons: [
            { id: 'lesson-4', title: 'Cocktail ingredients', type: 'Video tutorial', icon: '▶', completed: false },
            { id: 'lesson-5', title: 'Mixing techniques', type: 'Module lesson', icon: '▤', completed: false },
        ],
    },
    {
        id: 'module-3',
        title: 'Module 3: Customer Service',
        lessons: [
            { id: 'lesson-6', title: 'Guest service skills', type: 'Video tutorial', icon: '▶', completed: false },
            { id: 'lesson-7', title: 'Customer service quiz', type: 'Quiz', icon: '✓', completed: false },
        ],
    },
];

function Icon({ children }) {
    return (
        <span aria-hidden="true" className="inline-flex w-5 shrink-0 justify-center text-base leading-none">
            {children}
        </span>
    );
}

function Sidebar({ onLogout }) {
    return (
        <aside className="w-full shrink-0 bg-[#00529b] p-4 md:w-64 md:p-5">
            <nav aria-label="Main navigation" className="space-y-2">
                {sidebarItems.map((item) => (
                    <a
                        key={item.label}
                        href="#"
                        className={`flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition ${
                            item.active ? 'bg-[#1769ad] text-white' : 'text-blue-50 hover:bg-[#1769ad]'
                        }`}
                    >
                        <Icon>{item.icon}</Icon>
                        {item.label}
                    </a>
                ))}
                <button
                    type="button"
                    onClick={onLogout}
                    className="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-medium text-blue-50 transition hover:bg-[#1769ad]"
                >
                    <Icon>↪</Icon>
                    Logout
                </button>
            </nav>
        </aside>
    );
}

function ReaderOutline({ modules, openModules, setOpenModules, completedLessons, toggleLesson }) {
    const completedCount = completedLessons.size;
    const totalLessons = modules.reduce((total, module) => total + module.lessons.length, 0);
    const progress = Math.round((completedCount / totalLessons) * 100);

    function toggleModule(moduleId) {
        setOpenModules((current) => ({ ...current, [moduleId]: !current[moduleId] }));
    }

    return (
        <aside className="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:sticky lg:top-6 lg:max-h-[calc(100vh-3rem)] lg:overflow-y-auto">
            <div className="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p className="text-xs font-bold uppercase tracking-widest text-yellow-500">Learning path</p>
                    <h2 className="mt-1 text-xl font-light text-slate-700">Course Content</h2>
                </div>
                <span className="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-[#00529b]">
                    {completedCount}/{totalLessons}
                </span>
            </div>

            <div className="mb-6">
                <div className="mb-2 flex justify-between text-xs font-semibold text-slate-500">
                    <span>Course progress</span>
                    <span>{progress}%</span>
                </div>
                <div className="h-2.5 overflow-hidden rounded-full bg-slate-200">
                    <div className="h-full rounded-full bg-yellow-400 transition-all" style={{ width: `${progress}%` }} />
                </div>
            </div>

            <div className="space-y-3">
                {modules.map((module) => (
                    <section key={module.id} className="overflow-hidden rounded-xl border border-slate-200">
                        <button
                            type="button"
                            aria-expanded={Boolean(openModules[module.id])}
                            onClick={() => toggleModule(module.id)}
                            className="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-bold text-[#00529b] hover:bg-blue-50"
                        >
                            <span>{module.title}</span>
                            <span aria-hidden="true" className="text-lg leading-none">
                                {openModules[module.id] ? '−' : '+'}
                            </span>
                        </button>

                        {openModules[module.id] && (
                            <div className="relative border-t border-slate-200 px-4 py-2">
                                <div className="absolute bottom-4 left-[22px] top-4 w-0.5 bg-slate-200" />
                                {module.lessons.map((lesson) => {
                                    const isComplete = completedLessons.has(lesson.id);
                                    return (
                                        <button
                                            key={lesson.id}
                                            type="button"
                                            onClick={() => toggleLesson(lesson.id)}
                                            className="relative flex w-full gap-3 py-3 text-left"
                                        >
                                            <span
                                                className={`relative z-10 mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 text-[10px] font-bold ${
                                                    isComplete
                                                        ? 'border-yellow-400 bg-yellow-400 text-[#00529b]'
                                                        : 'border-slate-300 bg-white text-transparent'
                                                }`}
                                            >
                                                ✓
                                            </span>
                                            <span className="min-w-0 border-l-4 border-transparent pl-3">
                                                <span className={`block text-sm ${isComplete ? 'text-slate-400 line-through' : 'text-slate-800'}`}>
                                                    {lesson.title}
                                                </span>
                                                <span className="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                                                    <Icon>{lesson.icon}</Icon>
                                                    {lesson.type}
                                                </span>
                                            </span>
                                        </button>
                                    );
                                })}
                            </div>
                        )}
                    </section>
                ))}
            </div>
        </aside>
    );
}

export default function CourseReader() {
    const [modules] = useState(initialModules);
    const [openModules, setOpenModules] = useState({ 'module-1': true, 'module-2': false, 'module-3': false });
    const [completedLessons, setCompletedLessons] = useState(
        new Set(initialModules.flatMap((module) => module.lessons.filter((lesson) => lesson.completed).map((lesson) => lesson.id))),
    );
    const [searchOpen, setSearchOpen] = useState(false);
    const [readingTheme, setReadingTheme] = useState(false);

    const currentLesson = useMemo(() => modules[0].lessons[2], [modules]);

    function toggleLesson(lessonId) {
        setCompletedLessons((current) => {
            const next = new Set(current);
            next.has(lessonId) ? next.delete(lessonId) : next.add(lessonId);
            return next;
        });
    }

    function enterFullscreen() {
        document.documentElement.requestFullscreen?.();
    }

    return (
        <div className="min-h-screen bg-slate-50 text-slate-800">
            <header className="flex min-h-20 items-center justify-between bg-[#00529b] px-5 py-4 text-white shadow-md sm:px-8">
                <a href="#" className="text-xl font-bold tracking-tight">Bartending NCII</a>
                <button type="button" className="rounded-lg border border-white px-4 py-2 text-sm font-semibold hover:bg-white hover:text-[#00529b]">
                    Logout
                </button>
            </header>

            <div className="flex min-h-[calc(100vh-80px)] flex-col md:flex-row">
                <Sidebar onLogout={() => {}} />

                <main className={`min-w-0 flex-1 ${readingTheme ? 'bg-slate-900 text-slate-100' : 'bg-slate-50'}`}>
                    <div className="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/95 px-5 py-3 shadow-sm backdrop-blur sm:px-8">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-widest text-yellow-500">Module 1</p>
                            <h1 className="text-sm font-bold text-[#00529b] sm:text-base">Introduction to Bartending</h1>
                        </div>
                        <div className="flex items-center gap-1 text-[#00529b]">
                            <button type="button" title="Search lessons" onClick={() => setSearchOpen((open) => !open)} className="rounded-lg p-2 text-lg hover:bg-blue-50">⌕</button>
                            <button type="button" title="Toggle reading theme" onClick={() => setReadingTheme((dark) => !dark)} className="rounded-lg p-2 text-lg hover:bg-blue-50">◐</button>
                            <button type="button" title="Enter fullscreen" onClick={enterFullscreen} className="rounded-lg p-2 text-lg hover:bg-blue-50">⛶</button>
                        </div>
                    </div>

                    <div className="mx-auto max-w-7xl p-5 sm:p-8">
                        {searchOpen && (
                            <input
                                type="search"
                                autoFocus
                                placeholder="Search this course..."
                                className="mb-5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none ring-[#00529b] focus:ring-2"
                            />
                        )}

                        <div className="grid gap-6 xl:grid-cols-[minmax(280px,0.75fr)_minmax(0,1.6fr)]">
                            <ReaderOutline
                                modules={modules}
                                openModules={openModules}
                                setOpenModules={setOpenModules}
                                completedLessons={completedLessons}
                                toggleLesson={toggleLesson}
                            />

                            <article className="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                                <div
                                    className="relative flex min-h-[260px] items-end bg-cover bg-center p-6 sm:min-h-[360px] sm:p-10"
                                    style={{ backgroundImage: "linear-gradient(0deg, rgba(0, 48, 92, .82), rgba(0, 82, 155, .1)), url('https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1600&q=85')" }}
                                >
                                    <div className="max-w-2xl text-white">
                                        <p className="text-sm font-bold uppercase tracking-widest text-yellow-300">Lesson 03</p>
                                        <h2 className="mt-2 text-3xl font-bold sm:text-5xl">Workplace safety and bar setup</h2>
                                        <p className="mt-4 max-w-xl text-sm leading-6 text-blue-50 sm:text-base">Create a safe, efficient station before service begins.</p>
                                    </div>
                                </div>

                                <div className="prose prose-slate max-w-none px-6 py-8 sm:px-10">
                                    <p className="text-sm font-semibold text-[#00529b]">{currentLesson.type}</p>
                                    <h3 className="mt-2 text-2xl font-bold text-slate-800">Prepare the bar for service</h3>
                                    <p className="mt-4 leading-7 text-slate-600">
                                        A well-prepared bar keeps service smooth and protects both guests and the team. Start with a clean workstation, check your tools, and organize ingredients within easy reach.
                                    </p>
                                    <div className="mt-6 rounded-xl border-l-4 border-yellow-400 bg-yellow-50 p-4 text-sm leading-6 text-slate-700">
                                        Safety check: keep glassware stable, wipe spills immediately, and store sharp tools securely.
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => toggleLesson(currentLesson.id)}
                                        className="mt-8 rounded-xl bg-[#00529b] px-5 py-3 text-sm font-semibold text-white hover:bg-[#003f78]"
                                    >
                                        {completedLessons.has(currentLesson.id) ? 'Lesson completed' : 'Mark lesson complete'}
                                    </button>
                                </div>
                            </article>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}
