<x-layouts.app title="Home: Solutions, Training & Contact Overview">

    <!-- <x-banner /> -->

    <div class="relative flex h-auto min-h-screen w-full px-11 lg:px-4 flex-col group/design-root overflow-x-hidden font-display">
        <div class="layout-container flex h-full grow flex-col">
            <!-- Hero Section -->
            <div class="px-6 md:px-20 py-12">
                <div
                    class="relative overflow-hidden rounded-xl bg-slate-900 aspect-[21/9] md:aspect-[25/7] flex items-center px-12">
                    <div class="absolute inset-0 opacity-40 bg-gradient-to-r from-slate-950 to-transparent z-10"></div>
                    <div class="absolute inset-0 z-0 bg-cover bg-center"
                        data-alt="Modern corporate office lobby with glass walls"
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDozbfAufqU90OelPi1cMO__l9YUndYaLVWcycVBBW-bFr3FeVSJqwlqiE5oBAb5QD1TJndYuJiLYykLQR7PfwQJV8Gz7BFIZ0RZooIMbK4yhGR8jcMRTjc287XX_saREHRKBpTij_Qv6DxPrMKSOanKHTTcDWBBEPjO3jg8SM4QmmW_kXuB74szB-T8nWzTLVkSZaryEKbE76piySPJ-c5pSP7-nTZP6LDR6wkug_df4HO4wvElWz5u2I9hQ7QF959WBoQ-C2W56M');">
                    </div>
                    <div class="relative z-20 max-w-2xl mt-28">
                        <h1 class="text-white text-4xl md:text-4xl font-bold leading-tight mb-4">Contact Us: Get in
                            Touch</h1>
                        <p class="text-slate-300 text-lg max-w-lg">We’re here to help you scale your business with
                            cutting-edge IT solutions and world-class technical training.</p>
                    </div>
                </div>
            </div>
            <!-- Main Content Grid -->
            <main class="px-6 md:px-20 pb-20 grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Left Column: Contact Form -->
                <div class="lg:col-span-7 space-y-8">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-100 mb-2">Send us a message</h2>
                        <p class="text-slate-500 dark:text-slate-400">Fill out the form below and our team will get back
                            to you within 24 hours.</p>
                    </div>
                    <form
                        class="space-y-6 bg-white dark:bg-slate-900 p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">First
                                    Name</label>
                                <input
                                    class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                    placeholder="John" type="text" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Last
                                    Name</label>
                                <input
                                    class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                    placeholder="Doe" type="text" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Email
                                Address</label>
                            <input
                                class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                placeholder="john@company.com" type="email" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Service
                                Interest</label>
                            <select
                                class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none">
                                <option>IT Consulting</option>
                                <option>Cloud Migration</option>
                                <option>Corporate Training</option>
                                <option>Cybersecurity</option>
                                <option>Other Inquiry</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Your Message</label>
                            <textarea
                                class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none"
                                placeholder="Tell us about your project or training needs..." rows="5"></textarea>
                        </div>
                        <button
                            class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg shadow-primary/25"
                            type="submit">
                            <span class="material-symbols-outlined">send</span>
                            Send Message
                        </button>
                    </form>
                </div>
                <!-- Right Column: Locations & Map -->
                <div class="lg:col-span-5 space-y-8">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-100 mb-2">Our Locations</h2>
                        <p class="text-slate-500 dark:text-slate-400">Visit us at our global headquarters or local hubs.
                        </p>
                    </div>
                    <div class="space-y-6">
                        <!-- Headquarter -->
                        <div
                            class="flex gap-5 p-6 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-primary/50 transition-colors">
                            <div
                                class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined">corporate_fare</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-bold text-lg text-slate-900 dark:text-slate-100">Global Headquarters
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                                    123 Tech Avenue, Innovation Tower<br />
                                    Silicon Valley, CA 94043, USA
                                </p>
                                <div class="pt-2 flex items-center gap-4">
                                    <a class="text-primary text-sm font-semibold flex items-center gap-1"
                                        href="tel:+15551234567">
                                        <span class="material-symbols-outlined text-base">call</span> +1 (555) 123-4567
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- Training Center -->
                        <div
                            class="flex gap-5 p-6 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-primary/50 transition-colors">
                            <div
                                class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined">school</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-bold text-lg text-slate-900 dark:text-slate-100">Training &amp;
                                    Excellence Center</h3>
                                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                                    88 Learning Lane, Knowledge Square<br />
                                    London, E1 6AN, United Kingdom
                                </p>
                                <div class="pt-2 flex items-center gap-4">
                                    <a class="text-primary text-sm font-semibold flex items-center gap-1"
                                        href="tel:+442012345678">
                                        <span class="material-symbols-outlined text-base">call</span> +44 20 1234 5678
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Interactive Map Mockup -->
                    <div
                        class="relative w-full aspect-video rounded-xl overflow-hidden shadow-sm border border-slate-200 dark:border-slate-800">
                        <div
                            class="absolute inset-0 bg-slate-200 dark:bg-slate-800 flex items-center justify-center overflow-hidden">
                            <img class="w-full h-full object-cover opacity-60 mix-blend-multiply"
                                data-alt="Stylized map showing business center location" data-location="Silicon Valley"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuARjLAKvCn9wNrp1J4J33Tk5DS-KG-pRLDymMIIiuhSxUa8bt50ZprpceD4kVR_21cov6uOTDw0n72hHG9iwHLNAkGe8JBykLjt8EE31EntyXju7ISBqgh2w69FfwSvdM6P9EB0ATOGdZ8h92kolLYu9f9R_TMthsDxvPsvBVELEGZg3wzIESRyy1ZBS8yt_YyCSJGQ2kyqjgPpucCBi3BzptOiE-3oRAavZpIfrKCY5DzhCgh6VDzZzwE2uEBP4qOIF_36q6Ugny4" />
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2">
                                <div
                                    class="size-12 bg-primary text-white rounded-full flex items-center justify-center shadow-xl animate-pulse">
                                    <span class="material-symbols-outlined">location_on</span>
                                </div>
                                <span
                                    class="bg-white dark:bg-slate-900 px-3 py-1 rounded-full text-xs font-bold shadow-sm">Silicon
                                    Valley, CA</span>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-4 left-4 right-4 flex justify-between items-center bg-white/90 dark:bg-slate-900/90 backdrop-blur px-4 py-2 rounded-lg text-xs">
                            <span class="font-medium">Interactive Map View</span>
                            <button class="text-primary font-bold hover:underline">Open in Google Maps</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-layouts.app>