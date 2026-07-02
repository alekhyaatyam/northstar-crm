<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    Bell,
    BriefcaseBusiness,
    ChevronDown,
    LayoutDashboard,
    Menu,
    Search,
    Settings,
    UserRound,
    X,
} from '@lucide/vue';

const showingNavigationDropdown = ref(false);
const showingSearch = ref(false);
const showingNotifications = ref(false);
const searchQuery = ref('');
const page = usePage();

const user = computed(() => page.props.auth.user);

const navigation = [
    { name: 'Dashboard', href: route('dashboard'), icon: LayoutDashboard, active: route().current('dashboard') },
    { name: 'Accounts', href: route('accounts'), icon: BriefcaseBusiness, active: route().current('accounts') },
    { name: 'Analytics', href: route('analytics'), icon: BarChart3, active: route().current('analytics') },
    { name: 'Settings', href: route('profile.edit'), icon: Settings, active: route().current('profile.edit') },
];

const searchResults = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    if (!query) {
        return navigation;
    }

    return navigation.filter((item) => item.name.toLowerCase().includes(query));
});

const notifications = [
    { title: 'Renewal review due', body: 'Brightdesk needs a retention plan today.' },
    { title: 'Expansion signal', body: 'Acme Cloud invited 19 teammates this week.' },
    { title: 'Pipeline update', body: 'Enterprise pipeline is tracking 12% over target.' },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-950 dark:bg-slate-950 dark:text-slate-100">
        <aside
            class="fixed inset-y-0 left-0 z-30 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-6 dark:border-slate-800">
                <Link :href="route('dashboard')" class="flex items-center gap-3">
                    <ApplicationLogo class="h-9 w-9 fill-current text-cyan-600 dark:text-cyan-400" />
                    <div>
                        <div class="text-sm font-semibold tracking-wide text-slate-950 dark:text-white">Northstar CRM</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Revenue command</div>
                    </div>
                </Link>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-5">
                <Link
                    v-for="item in navigation"
                    :key="item.name"
                    :href="item.href"
                    :class="[
                        'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition',
                        item.active
                            ? 'bg-cyan-50 text-cyan-700 ring-1 ring-cyan-100 dark:bg-cyan-950/40 dark:text-cyan-200 dark:ring-cyan-900'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white',
                    ]"
                >
                    <component :is="item.icon" class="h-4 w-4" />
                    <span>{{ item.name }}</span>
                </Link>
            </nav>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                <div class="rounded-md bg-slate-100 p-3 dark:bg-slate-800">
                    <div class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Quarter target</div>
                    <div class="mt-2 flex items-end justify-between">
                        <span class="text-2xl font-semibold">$1.2M</span>
                        <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">74%</span>
                    </div>
                    <div class="mt-3 h-1.5 rounded-full bg-slate-200 dark:bg-slate-700">
                        <div class="h-1.5 w-[74%] rounded-full bg-cyan-500"></div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header
                class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95"
            >
                <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-950 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                        @click="showingNavigationDropdown = !showingNavigationDropdown"
                        aria-label="Toggle navigation"
                    >
                        <Menu v-if="!showingNavigationDropdown" class="h-5 w-5" />
                        <X v-else class="h-5 w-5" />
                    </button>

                    <div class="min-w-0 flex-1">
                        <slot name="header">
                            <h1 class="truncate text-base font-semibold text-slate-950 dark:text-white">Dashboard</h1>
                        </slot>
                    </div>

                    <button
                        type="button"
                        :class="[
                            'hidden h-10 w-10 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-950 sm:inline-flex dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white',
                            showingSearch ? 'bg-slate-100 text-slate-950 dark:bg-slate-800 dark:text-white' : '',
                        ]"
                        @click="showingSearch = !showingSearch; showingNotifications = false"
                        aria-label="Search"
                    >
                        <Search class="h-5 w-5" />
                    </button>
                    <button
                        type="button"
                        :class="[
                            'relative hidden h-10 w-10 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-950 sm:inline-flex dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white',
                            showingNotifications ? 'bg-slate-100 text-slate-950 dark:bg-slate-800 dark:text-white' : '',
                        ]"
                        @click="showingNotifications = !showingNotifications; showingSearch = false"
                        aria-label="Notifications"
                    >
                        <Bell class="h-5 w-5" />
                        <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-cyan-500"></span>
                    </button>

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-md border border-slate-200 bg-white px-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-800"
                            >
                                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-cyan-100 text-cyan-700 dark:bg-cyan-950 dark:text-cyan-200">
                                    <UserRound class="h-4 w-4" />
                                </span>
                                <span class="hidden max-w-32 truncate sm:inline">{{ user.name }}</span>
                                <ChevronDown class="h-4 w-4 text-slate-400" />
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                        </template>
                    </Dropdown>
                </div>

                <div
                    v-if="showingSearch"
                    class="border-t border-slate-200 bg-white px-4 py-4 sm:px-6 lg:px-8 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="mx-auto max-w-3xl">
                        <label class="sr-only" for="global-search">Search workspace</label>
                        <div class="relative">
                            <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                id="global-search"
                                v-model="searchQuery"
                                class="h-11 w-full rounded-md border-slate-200 pl-9 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                                placeholder="Search dashboard, accounts, analytics, settings"
                                type="search"
                                autofocus
                            />
                        </div>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            <Link
                                v-for="result in searchResults"
                                :key="result.name"
                                :href="result.href"
                                class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800"
                                @click="showingSearch = false"
                            >
                                {{ result.name }}
                            </Link>
                        </div>
                    </div>
                </div>

                <div
                    v-if="showingNotifications"
                    class="border-t border-slate-200 bg-white px-4 py-4 sm:px-6 lg:px-8 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="ml-auto max-w-md space-y-3">
                        <div
                            v-for="notification in notifications"
                            :key="notification.title"
                            class="rounded-md border border-slate-200 p-3 dark:border-slate-800"
                        >
                            <p class="text-sm font-semibold text-slate-950 dark:text-white">{{ notification.title }}</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ notification.body }}</p>
                        </div>
                    </div>
                </div>

                <div
                    :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                    class="border-t border-slate-200 bg-white lg:hidden dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="space-y-1 px-3 py-3">
                        <ResponsiveNavLink
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            :active="item.active"
                        >
                            {{ item.name }}
                        </ResponsiveNavLink>
                    </div>
                    <div class="border-t border-slate-200 px-4 py-3 dark:border-slate-800">
                        <div class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ user.name }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ user.email }}</div>
                    </div>
                </div>
            </header>

            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
