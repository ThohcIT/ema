<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                    EMA
                </h2>
            </div>
            <Form :action="route('admin.authenticate')" method="post" #default="{
                errors,
                hasErrors,
                processing,
                wasSuccessful,
                recentlySuccessful,
            }">
                <div class="mt-8 space-y-6">
                    <div class="space-y-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Email
                            </label>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm bg-white dark:bg-gray-800"
                                placeholder="Nhập email của bạn" />
                            <div v-if="errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ errors.email }}
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Mật khẩu
                            </label>
                            <input id="password" name="password" type="password" autocomplete="current-password"
                                required
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm bg-white dark:bg-gray-800"
                                placeholder="Nhập mật khẩu của bạn" />
                            <div v-if="errors.password" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ errors.password }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" />
                        <label for="remember" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            Nhớ mật khẩu
                        </label>
                    </div>

                    <div v-if="hasErrors && !errors.email && !errors.password"
                        class="text-sm text-red-600 dark:text-red-400 text-center">
                        Thông tin đăng nhập không chính xác.
                    </div>

                    <div>
                        <button type="submit" :disabled="processing"
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span v-if="processing">Đang đăng nhập...</span>
                            <span v-else>Đăng nhập</span>
                        </button>
                    </div>
                </div>
            </Form>
        </div>
    </div>
</template>

<script setup>
import { Form } from '@inertiajs/vue3';
</script>