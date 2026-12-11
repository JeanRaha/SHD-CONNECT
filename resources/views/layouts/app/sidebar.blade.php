<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                {{--  dashboard  --}}
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                {{--  beneficiere  --}}
                 <flux:sidebar.group  class="grid">
                    <flux:sidebar.item icon="home" :href="route('beneficiary.index')" :current="request()->routeIs('beneficiary.*')" wire:navigate>
                        {{ __('Beneficiary') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                {{--  deplecer  --}}
                <flux:sidebar.group  class="grid">
                    <flux:sidebar.item icon="home" :href="route('displacement.index')" :current="request()->routeIs('displacement.*')" wire:navigate>
                        {{ __('Deplecement') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                {{--  Rapport  --}}
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="home" :href="route('emergencyreport.index')" :current="request()->routeIs('emergencyreport.*')" wire:navigate>
                        {{ __('Rapport Emergent') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                {{--  Maison ou famille  --}}
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="home" :href="route('household.index')" :current="request()->routeIs('household.*')" wire:navigate>
                        {{ __('Maison') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                {{--  Intervention  --}}
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="home" :href="route('intervention.index')" :current="request()->routeIs('intervention.*')" wire:navigate>
                        {{ __('Intervention') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @if(auth()->user()->isOperationalStaff())
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="home" :href="route('needs.index')" :current="request()->routeIs('needs.*')" wire:navigate>{{ __('Besoins') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="home" :href="route('referrals.index')" :current="request()->routeIs('referrals.*')" wire:navigate>{{ __('Orientations') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="home" :href="route('resources.index')" :current="request()->routeIs('resources.*')" wire:navigate>{{ __('Ressources') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="home" :href="route('map.index')" :current="request()->routeIs('map.*')" wire:navigate>{{ __('Carte agrégée') }}</flux:sidebar.item>
                </flux:sidebar.group>
                @endif
                @if(auth()->user()->hasRole(['organization_admin','supervisor','system_admin']))
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="building-office-2" :href="route('organizations.index')" :current="request()->routeIs('organizations.*')" wire:navigate>{{ __('Organisations') }}</flux:sidebar.item>
                </flux:sidebar.group>
                @endif
                @if(auth()->user()->hasRole(['coordinator','analyst','auditor','supervisor','organization_admin','system_admin']))
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="folder-git-2" :href="route('reports.index')" :current="request()->routeIs('reports.*')" wire:navigate>
                        {{ __('Rapports') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endif
                @if(auth()->user()->hasRole(['auditor','supervisor','system_admin']))
                <flux:sidebar.group class="grid">
                    <flux:sidebar.item icon="book-open-text" :href="route('audit.index')" :current="request()->routeIs('audit.*')" wire:navigate>
                        {{ __('Journal d’audit') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
