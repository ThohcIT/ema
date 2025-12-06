<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Sidebar -->
        <aside
            class="fixed left-0 top-0 z-40 h-screen w-64 -translate-x-full border-r border-gray-200 bg-white transition-transform dark:border-gray-700 dark:bg-gray-800 lg:translate-x-0">
            <div class="flex h-full flex-col">
                <!-- Logo -->
                <div class="flex h-16 items-center border-b border-gray-200 px-6 dark:border-gray-700">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">EMA Panel</h1>
                </div>

                <!-- Menu -->
                <nav class="flex-1 space-y-1 px-3 py-4">
                    <a v-for="item in menuItems" :key="item.label" :href="item.url" :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2 transition-colors',
                        isActive(item.url)
                            ? 'bg-primary text-white'
                            : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'
                    ]">
                        <span class="h-5 w-5" v-html="item.icon"></span>
                        <span>{{ item.label }}</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="lg:pl-64">
            <!-- Header -->
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-gray-200 bg-white px-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:px-6 lg:px-8">
                <!-- Mobile menu button -->
                <button type="button"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-600 lg:hidden"
                    @click="sidebarOpen = !sidebarOpen">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Spacer -->
                <div class="flex-1"></div>

                <!-- User Menu -->
                <div class="relative flex items-center gap-3" ref="dropdownRef">
                    <button @click="changeDarkMode"
                        class="p-2 rounded-lg text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg v-if="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2}
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2}
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                    <button type="button"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                        @click="dropdownOpen = !dropdownOpen">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <span class="hidden sm:block">{{ $page.props.admin?.email }}</span>
                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': dropdownOpen }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div v-show="dropdownOpen"
                        class="absolute right-0 mt-2 w-48 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none dark:bg-gray-800 dark:ring-gray-700">
                        <div class="py-1">
                            <button type="button"
                                class="flex w-full items-center gap-3 px-4 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                                @click="handleLogout">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Đăng xuất</span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl">
                    <slot></slot>
                </div>
            </main>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div v-show="sidebarOpen" class="fixed inset-0 z-30 bg-gray-900 bg-opacity-50 lg:hidden"
            @click="sidebarOpen = false"></div>

        <!-- Mobile Sidebar -->
        <aside v-show="sidebarOpen"
            class="fixed left-0 top-0 z-40 h-screen w-64 border-r border-gray-200 bg-white transition-transform dark:border-gray-700 dark:bg-gray-800 lg:hidden">
            <div class="flex h-full flex-col">
                <!-- Logo -->
                <div class="flex h-16 items-center justify-between border-b border-gray-200 px-6 dark:border-gray-700">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">Admin Panel</h1>
                    <button type="button"
                        class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                        @click="sidebarOpen = false">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menu -->
                <nav class="flex-1 space-y-1 px-3 py-4">
                    <a v-for="item in menuItems" :key="item.label" :href="item.url" :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2 transition-colors',
                        isActive(item.url)
                            ? 'bg-primary text-white'
                            : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700'
                    ]">
                        <span class="h-5 w-5" v-html="item.icon"></span>
                        <span>{{ item.label }}</span>
                    </a>
                </nav>
            </div>
        </aside>
    </div>
</template>

<script>
import { router } from '@inertiajs/vue3';
import homeIcon from '@assets/imgs/icons/menu/home.svg?raw';
import usersIcon from '@assets/imgs/icons/menu/users.svg?raw';
import statsIcon from '@assets/imgs/icons/menu/stats.svg?raw';
import settingsIcon from '@assets/imgs/icons/menu/settings.svg?raw';

export default {
    data() {
        return {
            sidebarOpen: false,
            dropdownOpen: false,
            isDark: false,
            menuItems: [
                {
                    label: 'Trang chủ',
                    url: route('admin'),
                    icon: homeIcon,
                },
                {
                    label: 'Người dùng',
                    url: route('admin.users'),
                    icon: usersIcon,
                },
                {
                    label: 'Thống kê',
                    url: '#',
                    icon: statsIcon,
                },
                {
                    label: 'Cài đặt',
                    url: '#',
                    icon: settingsIcon,
                },
            ],
        };
    },
    mounted() {
        document.addEventListener('click', this.handleClickOutside);
    },
    beforeUnmount() {
        document.removeEventListener('click', this.handleClickOutside);
    },
    methods: {
        isActive(url) {
            if (!url || url === '#') {
                return false;
            }
            const currentUrl = this.$page.url;
            let itemUrl = url;
            try {
                const urlObj = new URL(url, window.location.origin);
                itemUrl = urlObj.pathname;
            } catch {
                itemUrl = url.startsWith('/') ? url : `/${url}`;
            }

            // Exact match
            if (currentUrl === itemUrl) {
                return true;
            }

            // For root/admin path, only match exactly
            if (itemUrl === '/admin' || itemUrl === '/') {
                return false;
            }

            // For other paths, check if current URL starts with item URL
            return currentUrl.startsWith(itemUrl + '/') || currentUrl.startsWith(itemUrl + '?');
        },
        changeDarkMode() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('isDark', this.isDark);
        },
        closeDropdown() {
            this.dropdownOpen = false;
        },
        handleLogout() {
            router.post(route('admin.logout'));
        },
        handleClickOutside(event) {
            if (this.$refs.dropdownRef && !this.$refs.dropdownRef.contains(event.target)) {
                this.closeDropdown();
            }
        },
    },
};
</script>
