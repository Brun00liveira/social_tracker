<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 p-6 selection:bg-blue-500 selection:text-white"
    >
        <div class="relative z-10 w-full sm:max-w-md">
            <div class="mb-8 flex justify-center">
                <Link href="/" class="transition-transform duration-300 hover:scale-110">
                    <ApplicationLogo class="h-16 w-16 fill-current text-blue-500 drop-shadow-[0_0_15px_rgba(59,130,246,0.5)]" />
                </Link>
            </div>

            <div
                class="overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-xl transition-all duration-500 hover:border-white/20"
            >
                <slot />
            </div>
        </div>

        <!-- Dynamic Background Elements -->
        <div class="fixed inset-0 -z-1 overflow-hidden">
            <div class="absolute -top-[10%] -left-[10%] h-[40%] w-[40%] rounded-full bg-blue-500/10 blur-[120px] animate-pulse"></div>
            <div class="absolute -bottom-[10%] -right-[10%] h-[40%] w-[40%] rounded-full bg-violet-500/10 blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
        </div>
    </div>
</template>
