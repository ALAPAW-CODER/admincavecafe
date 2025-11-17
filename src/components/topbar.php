<div class="flex-1 flex flex-col">

    <header class="sticky top-0 z-20 bg-gradient-to-r from-[#8B6F47] via-[#A0826D] to-[#6F5C3E] shadow-xl p-6 flex justify-between items-center border-b-4 border-[#5C4A2F]">

        <button class="md:hidden text-2xl text-white hover:text-[#F5E6D3] transition-colors duration-300" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="flex items-center gap-3">
            <img src="../img/commercialcoffee.png" alt="Cave Cafe Logo" class="w-12 h-12 object-cover">
            <h1 class="text-2xl font-bold text-white tracking-wide">
                <?= $page_title ?? "Admin" ?>
            </h1>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">

            <div class="hidden sm:flex items-center gap-2 bg-white bg-opacity-20 px-4 py-2 rounded-full">
                <i class="fas fa-circle text-green-400 text-xs animate-pulse"></i>
                <span class="text-white font-medium text-sm">Online</span>
            </div>

            <div class="relative">
                <button onclick="toggleDropdown('notification-dropdown')" class="relative text-white hover:bg-white hover:bg-opacity-20 p-3 rounded-full transition-all duration-300">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute top-2 right-2 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border-2 border-white/80"></span>
                    </span>
                </button>

                <div id="notification-dropdown" class="hidden absolute top-full right-0 mt-3 w-80 max-w-xs bg-white rounded-2xl shadow-xl ring-1 ring-black/5 z-30">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-[#2B1A12]">Notifications</h3>
                    </div>
                    <div class="py-2 max-h-80 overflow-y-auto">
                        <a href="#" class="flex items-center gap-4 px-4 py-3 hover:bg-gray-100 transition-colors duration-200">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex-shrink-0 flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[#2B1A12]">New booking confirmed!</p>
                                <span class="text-xs text-gray-500">Maria S. Clara - 1:00 PM</span>
                            </div>
                        </a>
                    </div>
                    <div class="p-3 bg-gray-50 border-t border-gray-200 rounded-b-2xl">
                        <a href="#" class="block text-center text-sm font-medium text-[#6F4E37] hover:text-[#2B1A12]">
                            View All Notifications
                        </a>
                    </div>
                </div>
            </div>
            <div class="h-8 w-px bg-white/20 hidden sm:block"></div>

            <div class="relative">
                <button onclick="toggleDropdown('profile-dropdown')" class="flex items-center gap-3 cursor-pointer hover:bg-white hover:bg-opacity-10 px-3 py-2 rounded-full transition-all duration-300">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#F5E6D3] to-[#D4A574] rounded-full flex items-center justify-center ring-2 ring-white/50">
                        <i class="fas fa-user text-[#5C4A2F] text-base"></i>
                    </div>
                    <span class="text-white font-medium hidden sm:inline">Admin</span>
                    <i class="fas fa-chevron-down text-white/70 text-xs hidden sm:inline"></i>
                </button>

                <div id="profile-dropdown" class="hidden absolute top-full right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl ring-1 ring-black/5 z-30">
                    <div class="p-3 border-b border-gray-200">
                        <p class="text-sm font-semibold text-[#2B1A12]">Admin User</p>
                        <p class="text-xs text-gray-500">admin</p>
                    </div>
                    <div class="py-2">
                        <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 hover:text-[#2B1A12] transition-colors duration-200">
                            <i class="fas fa-user-circle w-5 text-center text-gray-400"></i>
                            <span>My Profile</span>
                        </a>

                        <button id="settingsBtn" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 hover:text-[#2B1A12] transition-colors duration-200">
                            <i class="fas fa-cog w-5 text-center text-gray-400"></i>
                            <span>Settings</span>
                        </button>
                    </div>
                    <div class="p-2 border-t border-gray-200">
                        <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-sign-out-alt w-5 text-center"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div id="settingsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm hidden">
        <div class="w-full max-w-md rounded-3xl bg-white/90 shadow-lg ring-1 ring-[#D7A86E]/30 dark:bg-[#2B1A12] dark:ring-[#D7A86E]/50">
            <div class="p-8 space-y-6">
                <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-[#6F4E37]">
                    <h2 class="text-2xl font-bold text-[#2B1A12] dark:text-[#FAF3E0]">Settings</h2>
                    <button type="button" class="closeModalBtn text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors duration-200">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <div>
                        <label class="text-lg font-medium text-[#2B1A12] dark:text-[#FAF3E0]">Dark Mode</label>
                        <p class="text-sm text-[#6F4E37] dark:text-gray-400">Toggle dark or light theme.</p>
                    </div>

                    <button id="darkModeToggle" type="button" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-[#C9964C] focus:ring-offset-2" role="switch" aria-checked="false">
                        <span class="sr-only">Use setting</span>
                        <span id="darkModeToggleCircle" class="pointer-events-none inline-block h-5 w-5 translate-x-0 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                </div>

                <div class="flex justify-end gap-4 pt-6">
                    <button type="button" class="closeModalBtn rounded-full bg-gray-200 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 dark:bg-[#6F4E37] dark:text-[#FAF3E0] dark:hover:bg-[#8B6F47] transition-colors duration-200">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            if (!dropdown) return;
            const allDropdowns = [document.getElementById('notification-dropdown'), document.getElementById('profile-dropdown')];
            allDropdowns.forEach(d => {
                if (d && d.id !== dropdownId) d.classList.add('hidden');
            });
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const notificationArea = e.target.closest('#notification-dropdown, [onclick*="notification-dropdown"]');
            if (!notificationArea) document.getElementById('notification-dropdown')?.classList.add('hidden');

            const profileArea = e.target.closest('#profile-dropdown, [onclick*="profile-dropdown"], #settingsBtn');
            if (!profileArea) document.getElementById('profile-dropdown')?.classList.add('hidden');

            const settingsModal = document.getElementById('settingsModal');
            if (settingsModal && !settingsModal.classList.contains('hidden') && e.target === settingsModal) {
                settingsModal.classList.add('hidden');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const settingsModal = document.getElementById('settingsModal');
            const settingsBtn = document.getElementById('settingsBtn');
            const allCloseModalBtns = document.querySelectorAll('.closeModalBtn');
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeToggleCircle = document.getElementById('darkModeToggleCircle');
            const htmlEl = document.documentElement;

            function updateToggleState(theme) {
                if (!darkModeToggle || !darkModeToggleCircle) return;
                if (theme === 'dark') {
                    darkModeToggle.setAttribute('aria-checked', 'true');
                    darkModeToggle.classList.remove('bg-gray-200');
                    darkModeToggle.classList.add('bg-[#C9964C]'); // Dark "on" color
                    darkModeToggleCircle.classList.add('translate-x-5');
                } else {
                    darkModeToggle.setAttribute('aria-checked', 'false');
                    darkModeToggle.classList.add('bg-gray-200');
                    darkModeToggle.classList.remove('bg-[#C9964C]');
                    darkModeToggleCircle.classList.remove('translate-x-5');
                }
            }

            if (settingsBtn) {
                settingsBtn.addEventListener('click', () => {
                    const currentTheme = localStorage.getItem('theme') || (htmlEl.classList.contains('dark') ? 'dark' : 'light');
                    updateToggleState(currentTheme);
                    settingsModal.classList.remove('hidden');
                    document.getElementById('profile-dropdown').classList.add('hidden');
                });
            }

            allCloseModalBtns.forEach(btn => {
                btn.addEventListener('click', () => btn.closest('.fixed').classList.add('hidden'));
            });

            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', () => {
                    if (htmlEl.classList.contains('dark')) {
                        htmlEl.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                        updateToggleState('light');
                    } else {
                        htmlEl.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                        updateToggleState('dark');
                    }
                });
            }

            const savedTheme = localStorage.getItem('theme') || (htmlEl.classList.contains('dark') ? 'dark' : 'light');
            updateToggleState(savedTheme);
        });
    </script>