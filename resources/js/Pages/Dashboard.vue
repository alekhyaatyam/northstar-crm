<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    ArrowDownRight,
    ArrowUpRight,
    CheckCircle2,
    Circle,
    Download,
    Filter,
    MoreHorizontal,
    TrendingUp,
} from '@lucide/vue';

const props = defineProps({
    metrics: { type: Array, required: true },
    revenueSeries: { type: Array, required: true },
    pipelineSeries: { type: Array, required: true },
    accounts: { type: Array, required: true },
    channels: { type: Array, required: true },
    activity: { type: Array, required: true },
    tasks: { type: Array, required: true },
});

const showingFilters = ref(false);
const showingChannelMenu = ref(false);
const showingAccountMenu = ref(false);
const healthFilter = ref('All');

const barHeight = (value, series) => `${Math.max(18, (value / Math.max(...series)) * 100)}%`;

const healthClasses = {
    Healthy: 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:ring-emerald-900',
    Expansion: 'bg-cyan-50 text-cyan-700 ring-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:ring-cyan-900',
    Watch: 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900',
    Onboarding: 'bg-indigo-50 text-indigo-700 ring-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-300 dark:ring-indigo-900',
};

const healthOptions = computed(() => ['All', ...new Set(props.accounts.map((account) => account.health))]);

const filteredAccounts = computed(() => {
    if (healthFilter.value === 'All') {
        return props.accounts;
    }

    return props.accounts.filter((account) => account.health === healthFilter.value);
});

const downloadCsv = () => {
    const rows = [
        ['Account', 'Plan', 'Owner', 'MRR', 'Health', 'Activity'],
        ...filteredAccounts.value.map((account) => [
            account.name,
            account.plan,
            account.owner,
            account.mrr,
            account.health,
            account.lastActive,
        ]),
    ];
    const csv = rows.map((row) => row.map((cell) => `"${String(cell).replaceAll('"', '""')}"`).join(',')).join('\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const link = document.createElement('a');

    link.href = url;
    link.download = 'dashboard-accounts.csv';
    link.click();
    URL.revokeObjectURL(url);
};

const closeMenus = () => {
    showingChannelMenu.value = false;
    showingAccountMenu.value = false;
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex min-w-0 items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        SaaS analytics
                    </p>
                    <h1 class="truncate text-base font-semibold text-slate-950 dark:text-white sm:text-lg">
                        Revenue command center
                    </h1>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        :class="[
                            'inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-950 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white',
                            showingFilters ? 'border-cyan-300 text-cyan-700 dark:border-cyan-700 dark:text-cyan-300' : '',
                        ]"
                        @click="showingFilters = !showingFilters"
                        aria-label="Filter dashboard"
                    >
                        <Filter class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-cyan-600 text-white hover:bg-cyan-500"
                        @click="downloadCsv"
                        aria-label="Export report"
                    >
                        <Download class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </template>

        <div class="px-4 py-6 sm:px-6 lg:px-8">
            <section
                v-if="showingFilters"
                class="mb-6 rounded-md border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Account health</span>
                    <button
                        v-for="option in healthOptions"
                        :key="option"
                        type="button"
                        :class="[
                            'rounded-md px-3 py-1.5 text-sm font-medium ring-1',
                            healthFilter === option
                                ? 'bg-cyan-600 text-white ring-cyan-600'
                                : 'bg-white text-slate-600 ring-slate-200 hover:bg-slate-50 dark:bg-slate-950 dark:text-slate-300 dark:ring-slate-700 dark:hover:bg-slate-800',
                        ]"
                        @click="healthFilter = option"
                    >
                        {{ option }}
                    </button>
                </div>
            </section>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article
                    v-for="metric in metrics"
                    :key="metric.label"
                    class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ metric.label }}</p>
                        <span
                            :class="[
                                'inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs font-semibold',
                                metric.trend === 'up'
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300'
                                    : 'bg-cyan-50 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300',
                            ]"
                        >
                            <ArrowUpRight v-if="metric.trend === 'up'" class="h-3.5 w-3.5" />
                            <ArrowDownRight v-else class="h-3.5 w-3.5" />
                            {{ metric.change }}
                        </span>
                    </div>
                    <div class="mt-4 text-3xl font-semibold tracking-tight text-slate-950 dark:text-white">
                        {{ metric.value }}
                    </div>
                    <p class="mt-3 min-h-10 text-sm leading-5 text-slate-500 dark:text-slate-400">
                        {{ metric.detail }}
                    </p>
                </article>
            </section>

            <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(320px,0.8fr)]">
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Recurring revenue</p>
                            <h2 class="mt-1 text-lg font-semibold text-slate-950 dark:text-white">$284.6K MRR</h2>
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-md bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                            <TrendingUp class="h-4 w-4" />
                            12 month high
                        </div>
                    </div>
                    <div class="mt-6 flex h-72 items-end gap-2 rounded-md bg-slate-50 px-4 pb-4 pt-6 dark:bg-slate-950">
                        <div
                            v-for="(value, index) in revenueSeries"
                            :key="`revenue-${index}`"
                            class="flex min-w-0 flex-1 items-end"
                        >
                            <div
                                class="w-full rounded-t-md bg-cyan-500/90 transition hover:bg-cyan-400"
                                :style="{ height: barHeight(value, revenueSeries) }"
                                :title="`$${value}K`"
                            ></div>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-3 text-sm text-slate-500 sm:grid-cols-3 dark:text-slate-400">
                        <div><span class="font-semibold text-slate-900 dark:text-white">$41.8K</span> net expansion</div>
                        <div><span class="font-semibold text-slate-900 dark:text-white">96.2%</span> logo retention</div>
                        <div><span class="font-semibold text-slate-900 dark:text-white">24 days</span> sales cycle</div>
                    </div>
                </article>

                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Growth channels</p>
                            <h2 class="mt-1 text-lg font-semibold text-slate-950 dark:text-white">Pipeline mix</h2>
                        </div>
                        <div class="relative">
                            <button
                                type="button"
                                :class="[
                                    'inline-flex h-9 w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800',
                                    showingChannelMenu ? 'bg-slate-100 text-slate-950 dark:bg-slate-800 dark:text-white' : '',
                                ]"
                                @click="showingChannelMenu = !showingChannelMenu; showingAccountMenu = false"
                                aria-label="Channel options"
                            >
                                <MoreHorizontal class="h-5 w-5" />
                            </button>
                            <div
                                v-if="showingChannelMenu"
                                class="absolute right-0 z-10 mt-2 w-44 rounded-md border border-slate-200 bg-white p-1 shadow-lg dark:border-slate-800 dark:bg-slate-900"
                            >
                                <button type="button" class="w-full rounded px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" @click="closeMenus">
                                    View channel report
                                </button>
                                <button type="button" class="w-full rounded px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" @click="closeMenus">
                                    Compare periods
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 space-y-5">
                        <div v-for="channel in channels" :key="channel.name">
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700 dark:text-slate-200">{{ channel.name }}</span>
                                <span class="text-slate-500 dark:text-slate-400">{{ channel.amount }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                <div class="h-2 rounded-full bg-cyan-500" :style="{ width: `${channel.value}%` }"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex h-24 items-end gap-1.5">
                        <div
                            v-for="(value, index) in pipelineSeries"
                            :key="`pipeline-${index}`"
                            class="flex-1 rounded-t bg-indigo-400/80 dark:bg-indigo-500/80"
                            :style="{ height: barHeight(value, pipelineSeries) }"
                        ></div>
                    </div>
                </article>
            </section>

            <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.45fr)_minmax(320px,0.9fr)]">
                <article class="overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                        <div>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Customer health</p>
                            <h2 class="mt-1 text-lg font-semibold text-slate-950 dark:text-white">Priority accounts</h2>
                        </div>
                        <div class="relative">
                            <button
                                type="button"
                                :class="[
                                    'inline-flex h-9 w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800',
                                    showingAccountMenu ? 'bg-slate-100 text-slate-950 dark:bg-slate-800 dark:text-white' : '',
                                ]"
                                @click="showingAccountMenu = !showingAccountMenu; showingChannelMenu = false"
                                aria-label="Account table options"
                            >
                                <MoreHorizontal class="h-5 w-5" />
                            </button>
                            <div
                                v-if="showingAccountMenu"
                                class="absolute right-0 z-10 mt-2 w-44 rounded-md border border-slate-200 bg-white p-1 shadow-lg dark:border-slate-800 dark:bg-slate-900"
                            >
                                <button type="button" class="w-full rounded px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" @click="showingFilters = true; closeMenus()">
                                    Filter accounts
                                </button>
                                <button type="button" class="w-full rounded px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" @click="downloadCsv(); closeMenus()">
                                    Export CSV
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                                <tr>
                                    <th class="px-5 py-3">Account</th>
                                    <th class="px-5 py-3">Plan</th>
                                    <th class="px-5 py-3">Owner</th>
                                    <th class="px-5 py-3">MRR</th>
                                    <th class="px-5 py-3">Health</th>
                                    <th class="px-5 py-3">Activity</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                <tr v-for="account in filteredAccounts" :key="account.name" class="hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-950 dark:text-white">{{ account.name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.plan }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.owner }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900 dark:text-slate-100">{{ account.mrr }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span :class="['inline-flex rounded-md px-2 py-1 text-xs font-semibold ring-1', healthClasses[account.health]]">
                                            {{ account.health }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">{{ account.lastActive }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <div class="grid gap-6">
                    <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-semibold text-slate-950 dark:text-white">Recent activity</h2>
                        <div class="mt-5 space-y-4">
                            <div v-for="item in activity" :key="item.title" class="flex gap-3">
                                <div class="mt-1 h-2.5 w-2.5 rounded-full bg-cyan-500"></div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="font-medium text-slate-900 dark:text-slate-100">{{ item.title }}</p>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ item.time }}</span>
                                    </div>
                                    <p class="mt-1 text-sm leading-5 text-slate-500 dark:text-slate-400">{{ item.meta }}</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-semibold text-slate-950 dark:text-white">Team tasks</h2>
                        <div class="mt-5 space-y-3">
                            <div
                                v-for="task in tasks"
                                :key="task.label"
                                class="flex items-center gap-3 rounded-md border border-slate-200 px-3 py-3 dark:border-slate-800"
                            >
                                <CheckCircle2 v-if="task.done" class="h-5 w-5 shrink-0 text-emerald-500" />
                                <Circle v-else class="h-5 w-5 shrink-0 text-slate-300 dark:text-slate-600" />
                                <div class="min-w-0 flex-1">
                                    <p :class="['truncate text-sm font-medium', task.done ? 'text-slate-400 line-through' : 'text-slate-900 dark:text-slate-100']">
                                        {{ task.label }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ task.due }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
