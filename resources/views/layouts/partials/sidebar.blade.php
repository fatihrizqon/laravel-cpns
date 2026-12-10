<div id="application-sidebar" class="hs-overlay [--auto-close:lg] hs-overlay-open:translate-x-0 -translate-x-full transition-all duration-300 transform hidden fixed top-0 start-0 bottom-0 z-[60] w-64 bg-white border-e border-gray-200 pt-7 pb-10 overflow-y-auto lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:bg-neutral-800 dark:border-neutral-700 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
    <div class="px-6">
        <a class="flex-none text-xl font-semibold focus:outline-none focus:opacity-80 dark:text-white" href="{{ route('dashboard') }}" aria-label="Preline">
            {{ env('APP_NAME', 'Laravel') }}
        </a>
    </div>

    <nav class="hs-accordion-group p-6 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
        <ul class="space-y-1.5">
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('dashboard') }}">
                    <i data-lucide="layout-dashboard" class="size-4"></i>
                    Dashboard
                </a>
            </li>
            <li class="hs-accordion {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'active' : '' }}" id="master-data-accordion">
                <button type="button" class="hs-accordion-toggle w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" aria-expanded="{{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'true' : 'false' }}" aria-controls="master-data-accordion-sub">
                    <i data-lucide="database" class="size-4"></i>
                    Master Data
                    <i data-lucide="chevron-down" class="hs-accordion-active:rotate-180 ms-auto size-4 transition-transform"></i>
                </button>
                <div id="master-data-accordion-sub" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? '' : 'hidden' }}" role="region" aria-labelledby="master-data-accordion">
                    <ul class="ps-8 pt-1 space-y-1">
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('categories.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('categories.index') }}">
                                Categories
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('stimuli.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('stimuli.index') }}">
                                Stimuli
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('questions.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('questions.index') }}">
                                Questions
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('question-options.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('question-options.index') }}">
                                Question Options
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="hs-accordion {{ request()->routeIs('packages.*', 'exam.*') ? 'active' : '' }}" id="exam-accordion">
                <button type="button" class="hs-accordion-toggle w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('packages.*', 'exam.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" aria-expanded="{{ request()->routeIs('packages.*', 'exam.*') ? 'true' : 'false' }}" aria-controls="exam-accordion-sub">
                    <i data-lucide="clipboard-check" class="size-4"></i>
                    Simulation / Exam
                    <i data-lucide="chevron-down" class="hs-accordion-active:rotate-180 ms-auto size-4 transition-transform"></i>
                </button>
                <div id="exam-accordion-sub" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('packages.*', 'exam.*') ? '' : 'hidden' }}" role="region" aria-labelledby="exam-accordion">
                    <ul class="ps-8 pt-1 space-y-1">
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('packages.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('packages.index') }}">
                                Packages
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('exam.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('exam.index') }}">
                                Exam
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('users.index') }}">
                    <i data-lucide="users" class="size-4"></i>
                    User Management
                </a>
            </li>
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('packages.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('packages.index') }}">
                    <i data-lucide="package" class="size-4"></i>
                    Packages
                </a>
            </li>
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('exam.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('exam.index') }}">
                    <i data-lucide="clipboard-check" class="size-4"></i>
                    Exam
                </a>
            </li>
            <li class="hs-accordion {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'active' : '' }}" id="master-data-accordion">
                <button type="button" class="hs-accordion-toggle w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" aria-expanded="{{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? 'true' : 'false' }}" aria-controls="master-data-accordion-sub">
                    <i data-lucide="database" class="size-4"></i>
                    Master Data
                    <i data-lucide="chevron-down" class="hs-accordion-active:rotate-180 ms-auto size-4 transition-transform"></i>
                </button>
                <div id="master-data-accordion-sub" class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('categories.*', 'stimuli.*', 'questions.*', 'question-options.*') ? '' : 'hidden' }}" role="region" aria-labelledby="master-data-accordion">
                    <ul class="ps-8 pt-1 space-y-1">
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('categories.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('categories.index') }}">
                                Categories
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('stimuli.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('stimuli.index') }}">
                                Stimuli
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('questions.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('questions.index') }}">
                                Questions
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 {{ request()->routeIs('question-options.*') ? 'bg-gray-100 text-gray-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300' }}" href="{{ route('question-options.index') }}">
                                Question Options
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300" href="#">
                    <i data-lucide="check-square" class="size-4"></i>
                    Tasks
                </a>
            </li>
            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300" href="#">
                    <i data-lucide="trending-up" class="size-4"></i>
                    Sales Pipeline
                </a>
            </li>

            <li class="pt-5 pb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">Settings</span>
            </li>

            <li>
                <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300" href="{{ route('profile.edit') }}">
                    <i data-lucide="settings" class="size-4"></i>
                    Account Settings
                </a>
            </li>
        </ul>
    </nav>
</div>
