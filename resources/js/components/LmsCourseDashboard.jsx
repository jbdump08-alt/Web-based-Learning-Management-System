const navigationItems = [
    { label: 'Dashboard', icon: '⌂', active: true },
    { label: 'My Modules', icon: '▤' },
    { label: 'Video Tutorials', icon: '▶' },
    { label: 'Quizzes', icon: '✓' },
    { label: 'Calendar', icon: '□' },
    { label: 'Profile', icon: '○' },
];

const courseTopics = [
    {
        title: 'Getting started with bar tools',
        type: 'Video tutorial',
        icon: '▶',
        active: true,
    },
    {
        title: 'Overview of basic bar tools',
        type: 'Quiz',
        icon: '✓',
        active: true,
    },
    {
        title: 'Workplace safety and bar setup',
        type: 'Module lesson',
        icon: '▤',
        active: false,
    },
];

const modules = [
    {
        title: 'Module 1: Introduction to Bartending',
        description: 'Learn the fundamentals of bartending, bar tools, and workplace safety.',
        progress: 100,
    },
    {
        title: 'Module 2: Cocktail Preparation',
        description: 'Learn how to prepare classic and modern cocktails professionally.',
        progress: 70,
    },
    {
        title: 'Module 3: Customer Service in Bartending',
        description: 'Understand customer interaction, communication skills, and hospitality etiquette.',
        progress: 40,
    },
];

function Icon({ children }) {
    return (
        <span aria-hidden="true" className="inline-flex w-5 justify-center text-lg leading-none">
            {children}
        </span>
    );
}

function SidebarLink({ item }) {
    return (
        <a
            href="#"
            className={`flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition ${
                item.active
                    ? 'bg-[#1769ad] text-white'
                    : 'text-blue-50 hover:bg-[#1769ad]'
            }`}
        >
            <Icon>{item.icon}</Icon>
            {item.label}
        </a>
    );
}

function CourseContent() {
    return (
        <aside className="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 className="mb-6 text-xl font-light text-slate-700">Course Content</h2>
            <div className="relative">
                <div className="absolute bottom-3 left-[7px] top-3 w-0.5 bg-slate-200" />
                <div className="space-y-6">
                    {courseTopics.map((topic) => (
                        <div key={topic.title} className="relative flex gap-4">
                            <span
                                className={`relative z-10 mt-1 h-4 w-4 shrink-0 rounded-full border-2 ${
                                    topic.active
                                        ? 'border-yellow-400 bg-yellow-400'
                                        : 'border-slate-300 bg-white'
                                }`}
                            />
                            <div
                                className={`min-w-0 border-l-4 pl-4 ${
                                    topic.active ? 'border-yellow-400' : 'border-transparent'
                                }`}
                            >
                                <a href="#" className="text-sm font-semibold text-slate-800 hover:text-[#00529b]">
                                    {topic.title}
                                </a>
                                <p className="mt-2 flex items-center gap-2 text-xs text-slate-500">
                                    <Icon>{topic.icon}</Icon>
                                    {topic.type}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </aside>
    );
}

function ModuleCard({ module }) {
    return (
        <article className="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <header className="bg-[#00529b] px-6 py-5 text-center text-white">
                <h2 className="text-lg font-bold">{module.title}</h2>
            </header>
            <div className="px-6 py-7 text-center">
                <p className="min-h-12 text-slate-700">{module.description}</p>
                <div className="mt-6 flex flex-wrap justify-center gap-3">
                    <a
                        href="#"
                        className="rounded-xl bg-[#00529b] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#003f78]"
                    >
                        <Icon>▣</Icon> View PDF module
                    </a>
                    <a
                        href="#"
                        className="rounded-xl border-2 border-[#00529b] px-5 py-3 text-sm font-semibold text-[#00529b] transition hover:bg-blue-50"
                    >
                        <Icon>↗</Icon> Open in New Tab
                    </a>
                    <a
                        href="#"
                        className="rounded-xl border-2 border-[#00529b] px-5 py-3 text-sm font-semibold text-[#00529b] transition hover:bg-blue-50"
                    >
                        <Icon>↓</Icon> Download PDF
                    </a>
                </div>
                <div className="mt-7 h-3 overflow-hidden rounded-full bg-slate-200">
                    <div
                        className="h-full rounded-full bg-yellow-400 transition-all"
                        style={{ width: `${module.progress}%` }}
                    />
                </div>
                <p className="mt-2 text-right text-xs font-semibold text-slate-500">
                    {module.progress}% completed
                </p>
            </div>
        </article>
    );
}

export default function LmsCourseDashboard() {
    return (
        <div className="min-h-screen bg-slate-50 text-slate-800">
            <header className="flex min-h-20 items-center justify-between bg-[#00529b] px-5 py-4 text-white shadow-md sm:px-8">
                <a href="#" className="text-xl font-bold tracking-tight">
                    Bartending NCII
                </a>
                <button
                    type="button"
                    className="rounded-lg border border-white px-4 py-2 text-sm font-semibold transition hover:bg-white hover:text-[#00529b]"
                >
                    Logout
                </button>
            </header>

            <div className="flex min-h-[calc(100vh-80px)] flex-col md:flex-row">
                <aside className="w-full shrink-0 bg-[#00529b] p-4 md:w-64 md:p-5">
                    <nav aria-label="Main navigation" className="space-y-2">
                        {navigationItems.map((item) => (
                            <SidebarLink key={item.label} item={item} />
                        ))}
                        <button
                            type="button"
                            className="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-medium text-blue-50 transition hover:bg-[#1769ad]"
                        >
                            <Icon>↪</Icon>
                            Logout
                        </button>
                    </nav>
                </aside>

                <main className="flex-1 p-5 sm:p-8">
                    <div className="mx-auto max-w-7xl">
                        <div className="mb-8">
                            <p className="text-sm font-semibold uppercase tracking-widest text-yellow-500">
                                Bartending NCII Learning Hub
                            </p>
                            <h1 className="mt-2 text-3xl font-bold text-[#00529b]">My Modules</h1>
                            <p className="mt-2 text-slate-600">Continue building your professional bartending skills.</p>
                        </div>

                        <div className="grid gap-6 lg:grid-cols-[minmax(260px,0.75fr)_minmax(0,1.5fr)]">
                            <CourseContent />
                            <section className="space-y-6" aria-label="Learning modules">
                                {modules.map((module) => (
                                    <ModuleCard key={module.title} module={module} />
                                ))}
                            </section>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}
