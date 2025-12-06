<template>
    <Layout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Danh sách người dùng</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Quản lý tất cả người dùng trong hệ thống
                    </p>
                </div>
                <button
                    class="inline-flex items-center gap-2 rounded-lg bg-secondary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-secondary-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Thêm người dùng
                </button>
            </div>

            <!-- Search and Filters -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative flex-1 max-w-md">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input v-model="filters.search" @keyup.enter="handleSearch" type="text"
                        placeholder="Tìm kiếm người dùng..."
                        class="block w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 pr-3 text-sm placeholder-gray-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-indigo-400 dark:focus:ring-indigo-400" />
                </div>
                <div class="flex gap-2">
                    <select v-model="filters.status" @change="handleStatusChange"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Không hoạt động</option>
                    </select>
                </div>
            </div>

            <!-- Users Table -->
            <div
                class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Người dùng
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Số điện thoại
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Email
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Giới tính
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Trạng thái
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Ngày tạo
                                </th>
                                <th scope="col"
                                    class="relative px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <span class="sr-only">Thao tác</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="loading">
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex items-center justify-center">
                                        <svg class="animate-spin h-8 w-8 text-indigo-600"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        <span class="ml-2 text-gray-600 dark:text-gray-400">Đang tải...</span>
                                    </div>
                                </td>
                            </tr>
                            <tr v-else v-for="user in users.data" :key="user.id"
                                class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center">
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                                            <span class="text-sm font-medium">
                                                {{ user.full_name ? user.full_name.charAt(0).toUpperCase() :
                                                    user.phone_number.charAt(0) }}
                                            </span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ user.full_name || 'Chưa có tên' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ user.phone_number }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ user.email || '-' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span v-if="user.gender === 'male'" class="capitalize">Nam</span>
                                    <span v-else-if="user.gender === 'female'" class="capitalize">Nữ</span>
                                    <span v-else-if="user.gender === 'other'" class="capitalize">Khác</span>
                                    <span v-else>-</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span v-if="user.status === 'active'"
                                        class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Hoạt động
                                    </span>
                                    <span v-else
                                        class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                        {{ user.status || 'Không xác định' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ new Date(user.created_at).toLocaleDateString('vi-VN') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <button
                                            class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!loading && users.data.length === 0">
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Không có người
                                        dùng</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Bắt đầu bằng cách tạo người dùng mới.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="users.links && users.links.length > 3"
                    class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800 sm:px-6">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <button v-if="users.links[0]?.url" @click="handlePageChange(users.links[0].url)"
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Trước
                        </button>
                        <button v-if="users.links[users.links.length - 1]?.url"
                            @click="handlePageChange(users.links[users.links.length - 1].url)"
                            class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Sau
                        </button>
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Hiển thị
                                <span class="font-medium">{{ users.from || 0 }}</span>
                                đến
                                <span class="font-medium">{{ users.to || 0 }}</span>
                                trong tổng số
                                <span class="font-medium">{{ users.total || 0 }}</span>
                                kết quả
                            </p>
                        </div>
                        <div>
                            <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                <!-- Previous Button -->
                                <button v-if="users.links[0]?.url" @click="handlePageChange(users.links[0].url)"
                                    class="relative inline-flex items-center rounded-l-md px-4 py-2 text-sm font-semibold bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700"
                                    v-html="users.links[0].label">
                                </button>
                                <span v-else
                                    class="relative inline-flex items-center rounded-l-md px-4 py-2 text-sm font-semibold pointer-events-none opacity-50 bg-white text-gray-900 ring-1 ring-inset ring-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600"
                                    v-html="users.links[0]?.label || '&laquo; Previous'">
                                </span>

                                <!-- Page Numbers -->
                                <template v-for="(link, index) in displayedPages" :key="index">
                                    <button v-if="link.url" @click="handlePageChange(link.url)" :class="[
                                        'relative inline-flex items-center px-4 py-2 text-sm font-semibold',
                                        link.active
                                            ? 'z-10 bg-indigo-600 text-white focus:z-20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                                            : 'bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700',
                                    ]" v-html="link.label">
                                    </button>
                                    <span v-else :class="[
                                        'relative inline-flex items-center px-4 py-2 text-sm font-semibold pointer-events-none',
                                        'bg-white text-gray-900 ring-1 ring-inset ring-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600',
                                    ]" v-html="link.label">
                                    </span>
                                </template>

                                <!-- Next Button -->
                                <button v-if="users.links[users.links.length - 1]?.url"
                                    @click="handlePageChange(users.links[users.links.length - 1].url)"
                                    class="relative inline-flex items-center rounded-r-md px-4 py-2 text-sm font-semibold bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600 dark:hover:bg-gray-700"
                                    v-html="users.links[users.links.length - 1].label">
                                </button>
                                <span v-else
                                    class="relative inline-flex items-center rounded-r-md px-4 py-2 text-sm font-semibold pointer-events-none opacity-50 bg-white text-gray-900 ring-1 ring-inset ring-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600"
                                    v-html="users.links[users.links.length - 1]?.label || 'Next &raquo;'">
                                </span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script>
import Layout from '../../Layout/Admin.vue';

export default {
    components: {
        Layout,
    },
    data() {
        return {
            users: {
                data: [],
                links: [],
                from: null,
                to: null,
                total: 0,
                current_page: 1,
            },
            loading: false,
            filters: {
                search: '',
                status: '',
            },
        };
    },
    computed: {
        displayedPages() {
            if (!this.users.links || this.users.links.length <= 3) {
                return [];
            }

            const currentPage = this.users.current_page || 1;
            const lastPage = this.users.last_page || 1;

            // Get page number links (skip first "Previous" and last "Next")
            const pageLinks = this.users.links.slice(1, -1);

            if (lastPage <= 4) {
                // If total pages <= 4, show all
                return pageLinks;
            }

            const pages = [];
            const maxPages = 4;

            // Calculate which pages to show
            let startPage = Math.max(1, currentPage - 1);
            let endPage = Math.min(lastPage, startPage + maxPages - 1);

            // Adjust if we're near the end
            if (endPage === lastPage && lastPage > maxPages) {
                startPage = Math.max(1, lastPage - maxPages + 1);
            }

            // Always show first page if not in range
            if (startPage > 1) {
                pages.push(pageLinks[0]);
                if (startPage > 2) {
                    pages.push({ label: '...', url: null, active: false });
                }
            }

            // Add pages in range
            for (let i = startPage; i <= endPage; i++) {
                const link = pageLinks.find(l => {
                    if (!l.url) return false;
                    try {
                        const urlObj = new URL(l.url, window.location.origin);
                        const page = parseInt(urlObj.searchParams.get('page') || '1');
                        return page === i;
                    } catch {
                        return false;
                    }
                });
                if (link) {
                    pages.push(link);
                }
            }

            // Always show last page if not in range
            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    pages.push({ label: '...', url: null, active: false });
                }
                pages.push(pageLinks[pageLinks.length - 1]);
            }

            return pages;
        },
    },
    mounted() {
        this.fetchUsers();
    },
    methods: {
        async fetchUsers(page = 1) {
            this.loading = true;
            try {
                const response = await window.axios.get(route('admin.users.data'), {
                    params: {
                        ...this.filters,
                        page: page,
                    },
                });

                this.users = response.data;
            } catch (error) {
                console.error('Error fetching users:', error);
            } finally {
                this.loading = false;
            }
        },
        handlePageChange(url) {
            if (!url) {
                return;
            }

            // Extract page number from URL
            const urlObj = new URL(url, window.location.origin);
            const page = urlObj.searchParams.get('page') || 1;
            this.fetchUsers(page);
        },
        handleSearch() {
            this.fetchUsers(1);
        },
        handleStatusChange() {
            this.fetchUsers(1);
        },
    },
};
</script>
