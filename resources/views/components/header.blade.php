<header
    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-10 lg:px-6 py-8
           sticky top-0 z-50 w-full
           bg-gray-100/80 dark:bg-gray-500/80 backdrop-blur-md">

    <!-- Logo & Title -->
    <div class="flex items-center gap-2 text-primary">
        <div class="lg:size-13 rounded-2xl text-white flex items-center justify-center">
            <img src="{{ asset('images/logo.png') }}" alt="Company Logo" class="w-10 h-10 object-contain">
        </div>
        <h2 class="text-slate-900 dark:text-slate-100 text-xl lg:text-[24px] font-bold leading-tight tracking-tight">
           <span>P</span>ro<span>T</span>ech Training & IT Solution Provider
        </h2>
    </div>

    <!-- Navigation Menu -->
    <nav class="hidden lg:flex items-center gap-8 lg:gap-3">
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="/">Home</a>
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="about_us">About Us</a>
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="announcement">Announcement</a>
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="training">Training</a>
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="portfolio">Portfolio</a>
        <a class="text-slate-600 dark:text-slate-400 hover:text-primary transition-colors text-sm font-medium" href="contact_us">Contact</a>
    </nav>

    <!-- Search + Button -->
    <div class="flex items-center gap-2">
        <label class="hidden md:flex flex-col min-w-40 !h-10 max-w-64 relative">
            <div class="flex w-full flex-1 items-stretch rounded-lg h-full overflow-hidden">
                <div class="text-slate-500 flex bg-slate-100 dark:bg-slate-800 items-center justify-center pl-4">
                    <span class="material-symbols-outlined text-xl">search</span>
                </div>
                <input
                    class="form-input flex w-full min-w-0 flex-1 border-none bg-slate-100 dark:bg-slate-800 focus:ring-0 h-full placeholder:text-slate-500 px-4 text-sm font-normal"
                    placeholder="Search case studies..." />
            </div>
        </label>
        <button
            class="flex min-w-[120px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-3 bg-primary text-white text-sm font-bold leading-normal transition-transform active:scale-95">
            Get a Quote
        </button>
    </div>
</header>