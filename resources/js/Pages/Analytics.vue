<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Activity, BarChart3, TrendingUp } from '@lucide/vue';

defineProps({
    segments: { type: Array, required: true },
    cohorts: { type: Array, required: true },
});
</script>

<template>
    <Head title="Analytics" />

    <AuthenticatedLayout>
        <template #header>
            <div class="min-w-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Analytics</p>
                <h1 class="truncate text-base font-semibold text-slate-950 dark:text-white sm:text-lg">Revenue performance</h1>
            </div>
        </template>

        <div class="px-4 py-6 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-3">
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Net revenue retention</p>
                        <TrendingUp class="h-5 w-5 text-emerald-500" />
                    </div>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">118%</p>
                </article>
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Qualified pipeline</p>
                        <BarChart3 class="h-5 w-5 text-cyan-500" />
                    </div>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">$642K</p>
                </article>
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Activation rate</p>
                        <Activity class="h-5 w-5 text-indigo-500" />
                    </div>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">74%</p>
                </article>
            </section>

            <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,0.8fr)]">
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-950 dark:text-white">Cohort performance</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Retention and expansion by signup month.</p>
                    <div class="mt-6 space-y-5">
                        <div v-for="cohort in cohorts" :key="cohort.month" class="grid gap-3 sm:grid-cols-[56px_1fr_1fr] sm:items-center">
                            <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ cohort.month }}</div>
                            <div>
                                <div class="mb-1 flex justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span>Retention</span>
                                    <span>{{ cohort.retention }}%</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-2 rounded-full bg-cyan-500" :style="{ width: `${cohort.retention}%` }"></div>
                                </div>
                            </div>
                            <div>
                                <div class="mb-1 flex justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span>Expansion</span>
                                    <span>{{ cohort.expansion }}%</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-2 rounded-full bg-indigo-500" :style="{ width: `${cohort.expansion}%` }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-semibold text-slate-950 dark:text-white">Revenue by segment</h2>
                    <div class="mt-6 space-y-5">
                        <div v-for="segment in segments" :key="segment.name">
                            <div class="mb-2 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ segment.name }}</p>
                                    <p class="text-xs text-emerald-600 dark:text-emerald-400">{{ segment.growth }}</p>
                                </div>
                                <p class="font-semibold text-slate-950 dark:text-white">{{ segment.revenue }}</p>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                <div class="h-2 rounded-full bg-cyan-500" :style="{ width: `${segment.share}%` }"></div>
                            </div>
                        </div>
                    </div>
                </article>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
