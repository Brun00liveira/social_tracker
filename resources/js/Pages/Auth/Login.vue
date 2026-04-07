<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Acesso Social Tracker" />

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold tracking-tight text-white">Bem-vindo de volta</h1>
            <p class="mt-2 text-slate-400">Entre na sua conta para continuar monitorando.</p>
        </div>

        <div v-if="status" class="mb-4 rounded-xl bg-emerald-500/10 p-4 text-sm font-medium text-emerald-400 border border-emerald-500/20">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="email" value="Seu E-mail" />

                <div class="mt-1 relative">
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="exemplo@agencia.com"
                    />
                </div>

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <InputLabel for="password" value="Sua Senha" />
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition-colors"
                    >
                        Esqueceu a senha?
                    </Link>
                </div>

                <div class="mt-1">
                    <TextInput
                        id="password"
                        type="password"
                        class="block w-full"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                </div>

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer group">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-slate-400 group-hover:text-slate-300 transition-colors">Lembrar-me</span>
                </label>
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full"
                    :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                    :disabled="form.processing"
                >
                    Entrar no Painel
                </PrimaryButton>
            </div>

            <div class="text-center pt-4">
                <p class="text-sm text-slate-400">
                    Ainda não tem conta?
                    <Link
                        :href="route('register')"
                        class="font-bold text-blue-400 hover:text-blue-300 transition-colors ml-1"
                    >
                        Cadastre-se agora
                    </Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
