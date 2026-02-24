<x-layouts.app title="Home: Solutions, Training & Contact Overview">

    <!-- <x-banner /> -->
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <main class="flex-1">
                <!-- Hero Section -->
                <section class="max-w-[1280px] mx-auto px-10 lg:px-14 py-16">
                    <div class="max-w-3xl">
                        <h1
                            class="text-slate-900 dark:text-slate-100 text-4xl font-black leading-tight tracking-tight mb-6">
                            Solutions Portfolio <br /><span class="text-primary">Our Clients &amp; Projects</span>
                        </h1>
                        <p class="text-slate-600 dark:text-slate-400 text-xl font-normal max-w-2xl leading-relaxed">
                            Empowering industry leaders through mission-critical IT infrastructure, cloud modernization,
                            and bespoke software engineering.
                        </p>
                    </div>
                </section>
                <!-- Filter Tabs -->
                <div
                    class="sticky top-[73px] bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md z-40 border-b border-slate-200 dark:border-slate-800">
                    <div class="max-w-[1280px] mx-auto px-10 lg:px-14">
                        <div class="flex gap-8 overflow-x-auto no-scrollbar">
                            <button
                                class="flex flex-col items-center justify-center border-b-[3px] border-primary text-primary pb-3 pt-4 whitespace-nowrap">
                                <span class="text-sm font-bold uppercase tracking-wider">All Projects</span>
                            </button>
                            <button
                                class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 pb-3 pt-4 transition-colors whitespace-nowrap">
                                <span class="text-sm font-bold uppercase tracking-wider">Infrastructure</span>
                            </button>
                            <button
                                class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 pb-3 pt-4 transition-colors whitespace-nowrap">
                                <span class="text-sm font-bold uppercase tracking-wider">Software Dev</span>
                            </button>
                            <button
                                class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 pb-3 pt-4 transition-colors whitespace-nowrap">
                                <span class="text-sm font-bold uppercase tracking-wider">Cloud &amp; Security</span>
                            </button>
                            <button
                                class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 pb-3 pt-4 transition-colors whitespace-nowrap">
                                <span class="text-sm font-bold uppercase tracking-wider">Training</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Grid Layout -->
                <section class="max-w-[1280px] mx-auto px-10 py-12 lg:px-14">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Project Card 1 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="High-tech data center with blue neon lighting"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCyHrSeeKM6XXW-kYx7rsv4LSQjNxIR1QiDDbaRD7q4VV9aWajAjvLC3kb7eSJzJjI1C7RDFo4teu71s4A2Yjez0R5LcDrpvpOPPh43BoarVmlmv5AIfc1KZbhNMm3N5zNsZN1IkJPzY6tCfpVJPeoYCG_iQW1d-zqZp6hgHKKwuq_1O_-nCox8R5Fyhf7zO33AXHWFrSsx16jV5l7Zv7eBmsq0qsumLzqdgurWkyId0w1U1SteE7rZRILoolh_H1GrxbsG8Pm3Yns')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Infrastructure</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span class="material-symbols-outlined text-primary">corporate_fare</span>
                                    </div>
                                    <h3 class="text-lg font-bold">Global Data Center Sync</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Redesigned core network architecture for a Fortune 500 retailer, enabling real-time
                                    inventory sync across 4,000+ locations globally.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Cisco
                                            SD-WAN</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Fortinet</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">BGP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Project Card 2 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="Dashboard interface with colorful analytics charts"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBguXi8e3xNfaEvvCVj1Q2fb02JSp2ruMA5W1EJkcndTRLkHu-cHNSPgJ8aJNF1wiIXQZJwbR-dtxu0sMJ7cbgLoqCc2Wxax_nznWqbxvnj8kvfgI02pYAUPzS0JPLIaoaOrl9xslpsycoiIOB3cykaP99UYbEdSgLy88adfKWLDCg8OkXgITSn9BZWlnQnkJa1q49QzqKU6BPnNNDZ5R_LiNwLLeSJal7W3q1z5jNElPaCecqM1oYkTt5yxoOqnCEI2LY_6udbP4E')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Software
                                        Dev</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span class="material-symbols-outlined text-primary">account_balance</span>
                                    </div>
                                    <h3 class="text-lg font-bold">FinTech Analytics Engine</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Developed a high-frequency trading analytics platform capable of processing 1M+
                                    transactions per second with microsecond latency.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Rust</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Kafka</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">React</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Project Card 3 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="Earth digital visualization representing cloud network"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAvOoMmVPXGDIRExPXqCrmNQdu2OwqjAxCh2LXqj_VQzfMYaLkge77S7YnoJlLXcXMcXh2hSXvW33KEPj5dm2VJksmvY9_3nk_59Pt0NAof1MC2Riz_WLxolvIDucUz1aOy4Nf8p9Z_2pGfNtH9wTbdPNM7p60sqBBZq3OrG_y4uC1kQqZZHjSpt0nT4tcDqZtXmzlESxJwpz9TuryhHLBHr4_cdgZMRTFEgptLcqI6i0Y6AB_sLbP2exeDHzYJhnP-xrctBpg66pI')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Cloud
                                        &amp; Security</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span class="material-symbols-outlined text-primary">security</span>
                                    </div>
                                    <h3 class="text-lg font-bold">Zero-Trust Cloud Migration</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Orchestrated a secure migration of legacy ERP systems to a serverless AWS
                                    environment using Zero-Trust security protocols.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">AWS
                                            Lambda</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Terraform</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Okta</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Project Card 4 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="Close-up of industrial machinery and sensors"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDiOEQ9ZfFY_Tr9XV4xfBZTtb7zCYZAf_qktVLWvRH5gNEFhMh0CWrEfdiCgDk1B2eFEjnw8TIKGsI5yZXg6jI1luM9CXMaZBOLVcgRHjPMIIb8hN9vjly_v2RweDEdx2ngAnEBnNfRpaG5J3fBfErTwsV6ivk9i0gqbd6PiNyJcj71Mc0AcwFd6HvfF-i5qMkZO0fRBAfb4YotdMd4-PpcCu_W1BmZlcFVu_031ojIt8mgayA2CFLFID5bXgaz2DOEnFnuCJMnWn0')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Infrastructure</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span
                                            class="material-symbols-outlined text-primary">precision_manufacturing</span>
                                    </div>
                                    <h3 class="text-lg font-bold">Smart Factory IoT</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Implemented a full-stack IoT sensor network for a manufacturing plant, reducing
                                    downtime by 35% through predictive maintenance.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">MQTT</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Edge
                                            Computing</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Python</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Project Card 5 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="Team of engineers working together in a modern office"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBBAar9jqvTeDhG22a_jBwtDSjm9xD-1LvsLgECZaGwikzB4Sl8I7B_KENnKq_OUPhA9q2gqOMmHmNhLlHK_11faTlZL3vldhXywlaTPsW2A1Vxux0WlOGarOJXAdK5nMw46d0eBsIXVPiCmFSPy3_Q9Z3HCGheonu1hlxC_KTd_9tHWhVa3bRzIl4SYrTPxViGYb9QaVO9h31AxujJQPfxYFTjbojcic1HUT8DpP5fLLspdkkes9Ijzb0n03EtqtXnRMdU8Gta0ik')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Training</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span class="material-symbols-outlined text-primary">school</span>
                                    </div>
                                    <h3 class="text-lg font-bold">DevOps Upskilling Program</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Trained over 200 in-house developers for a government agency on CI/CD pipelines,
                                    containerization, and modern Agile methodologies.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Docker</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Kubernetes</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Agile</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Project Card 6 -->
                        <div
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                            <div class="relative overflow-hidden h-56">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    data-alt="Mobile screens showing a modern UI design"
                                    style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBmEVLTcFy64l0_VK46IOw9QI0nPrcVzoYiEr7BDZrv7RcIXNX-fF-pDWNHzgmY3SfiqaLBic3aoQQJ7NAm2cQyt7u1pJBPFk4KUCB77ZcwN1ikiL5v7ht1ApsW4wFjVoAQlaBfVQmpFDoWlGwpMKxSS-mQl3LNvmTePZbYmiccat7kXU2JXx2h0Plr15kp98VK2wHNUL3D9lad837_bWVdBZhy-9TI571NghbTXn-etgTZS8CWi56Gl0CH-p28NKowO0-GB2WDQuU')">
                                </div>
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-primary/90 text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded">Software
                                        Dev</span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="size-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center p-2">
                                        <span class="material-symbols-outlined text-primary">shopping_bag</span>
                                    </div>
                                    <h3 class="text-lg font-bold">E-Commerce Hyper-Scale</h3>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    Built a headless commerce solution for a fashion brand, resulting in a 40% increase
                                    in mobile conversion rates.
                                </p>
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Next.js</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">Node.js</span>
                                        <span
                                            class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-bold rounded uppercase tracking-tighter">PostgreSQL</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Marquee Section -->
                <div class="py-20 bg-slate-50 dark:bg-slate-900/50 border-y border-slate-200 dark:border-slate-800 overflow-hidden">
                    <div class="max-w-[1280px] mx-auto px-10 mb-10">
                        <h2 class="text-slate-900 dark:text-slate-100 text-2xl font-bold leading-tight tracking-tight text-center">
                            Trusted by Industry Leaders
                        </h2>
                    </div>
                    <div class="relative w-full overflow-hidden">
                        <div class="flex animate-marquee whitespace-nowrap">
                            <!-- Repeat logos for continuous effect -->
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 italic">
                                <span class="material-symbols-outlined text-4xl not-italic">rocket_launch</span> TECHNE
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10">
                                <span class="material-symbols-outlined text-4xl">cloud_queue</span> NEXUS CLOUD
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 underline decoration-primary">
                                INFRA+
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 uppercase tracking-widest">
                                GlobalBank
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10">
                                <span class="material-symbols-outlined text-4xl">bolt</span> VOLT-M
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 italic">
                                <span class="material-symbols-outlined text-4xl not-italic">shield_with_heart</span> SECURELY
                            </div>

                            <!-- Repeat logos again for smooth infinite scroll -->
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 italic">
                                <span class="material-symbols-outlined text-4xl not-italic">rocket_launch</span> TECHNE
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10">
                                <span class="material-symbols-outlined text-4xl">cloud_queue</span> NEXUS CLOUD
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 underline decoration-primary">
                                INFRA+
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 uppercase tracking-widest">
                                GlobalBank
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10">
                                <span class="material-symbols-outlined text-4xl">bolt</span> VOLT-M
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 dark:text-slate-600 font-bold text-2xl px-10 italic">
                                <span class="material-symbols-outlined text-4xl not-italic">shield_with_heart</span> SECURELY
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Call to Action -->
                <section class="max-w-[1280px] mx-auto px-10 lg:px-14 py-24 text-center">
                    <div class="bg-primary/10 dark:bg-primary/5 rounded-3xl p-12 border border-primary/20">
                        <h2 class="text-3xl font-bold mb-4">Have a complex challenge?</h2>
                        <p class="text-slate-600 dark:text-slate-400 text-lg mb-8 max-w-xl mx-auto">
                            Let our team of engineers and consultants design a tailored solution that drives your
                            business forward.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <button
                                class="bg-primary hover:bg-primary/90 text-white font-bold py-4 px-8 rounded-xl transition-all">
                                Schedule a Free Consultation
                            </button>
                            <button
                                class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-bold py-4 px-8 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                                View Training Catalog
                            </button>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-layouts.app>