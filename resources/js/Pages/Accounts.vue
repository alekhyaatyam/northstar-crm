<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Building2, Download, Filter, Search } from '@lucide/vue';
import { computed, ref } from 'vue';

const props = defineProps({
    accounts: { type: Array, required: true },
});

const showingFilters = ref(false);
const searchQuery = ref('');
const planFilter = ref('All');

const healthClasses = {
    Healthy: 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:ring-emerald-900',
    Expansion: 'bg-cyan-50 text-cyan-700 ring-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:ring-cyan-900',
    Watch: 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900',
    Onboarding: 'bg-indigo-50 text-indigo-700 ring-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-300 dark:ring-indigo-900',
};

const planOptions = computed(() => ['All', ...new Set(props.accounts.map((account) => account.plan))]);

const filteredAccounts = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.accounts.filter((account) => {
        const matchesPlan = planFilter.value === 'All' || account.plan === planFilter.value;
        const matchesSearch = !query || [account.name, account.plan, account.owner, account.health]
            .some((value) => value.toLowerCase().includes(query));

        return matchesPlan && matchesSearch;
    });
});

const downloadCsv = () => {
    const rows = [
        ['Account', 'Plan', 'Owner', 'MRR', 'Users', 'Renewal', 'Health'],
        ...filteredAccounts.value.map((account) => [
            account.name,
            account.plan,
            account.owner,
            account.mrr,
            account.users,
            account.renewal,
            account.health,
        ]),
    ];
    const csv = rows.map((row) => row.map((cell) => `"${String(cell).replaceAll('"', '""')}"`).join(',')).join('\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const link = document.createElement('a');

    link.href = url;
    link.download = 'accounts.csv';
    link.click();
    URL.revokeObjectURL(url);
};
</script>

<template>
    <Head title="Accounts" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex min-w-0 items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Customer accounts</p>
                    <h1 class="truncate text-base font-semibold text-slate-950 dark:text-white sm:text-lg">Account health workspace</h1>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        :class="[
                            'inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300',
                            showingFilters ? 'border-cyan-300 text-cyan-700 dark:border-cyan-700 dark:text-cyan-300' : '',
                        ]"
                        @click="showingFilters = !showingFilters"
                        aria-label="Filter accounts"
                    >
                        <Filter class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-cyan-600 text-white hover:bg-cyan-500"
                        @click="downloadCsv"
                        aria-label="Export accounts"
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
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Plan</span>
                    <button
                        v-for="option in planOptions"
                        :key="option"
                        type="button"
                        :class="[
                            'rounded-md px-3 py-1.5 text-sm font-medium ring-1',
                            planFilter === option
                                ? 'bg-cyan-600 text-white ring-cyan-600'
                                : 'bg-white text-slate-600 ring-slate-200 hover:bg-slate-50 dark:bg-slate-950 dark:text-slate-300 dark:ring-slate-700 dark:hover:bg-slate-800',
                        ]"
                        @click="planFilter = option"
                    >
                        {{ option }}
                    </button>
                </div>
            </section>

            <section class="grid gap-4 md:grid-cols-3">
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Managed accounts</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">{{ filteredAccounts.length }}</p>
                </article>
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Enterprise seats</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">318</p>
                </article>
                <article class="rounded-md border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Renewals this quarter</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950 dark:text-white">$116K</p>
                </article>
            </section>

            <section class="mt-6 overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-950 dark:text-white">Priority accounts</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Mock account data passed from Laravel through Inertia props.</p>
                    </div>
                    <div class="relative w-full sm:w-72">
                        <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                        <input
                            v-model="searchQuery"
                            class="h-10 w-full rounded-md border-slate-200 pl-9 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                            placeholder="Search accounts"
                            type="search"
                        />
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
                                <th class="px-5 py-3">Users</th>
                                <th class="px-5 py-3">Renewal</th>
                                <th class="px-5 py-3">Health</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr v-for="account in filteredAccounts" :key="account.name" class="hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-md bg-cyan-50 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300">
                                            <Building2 class="h-4 w-4" />
                                        </span>
                                        <span class="font-medium text-slate-950 dark:text-white">{{ account.name }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.plan }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.owner }}</td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900 dark:text-slate-100">{{ account.mrr }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.users }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ account.renewal }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span :class="['inline-flex rounded-md px-2 py-1 text-xs font-semibold ring-1', healthClasses[account.health]]">{{ account.health }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
