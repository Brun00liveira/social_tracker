<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Criar Conta - Social Tracker" />

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold tracking-tight text-white">Criar sua conta</h1>
            <p class="mt-2 text-slate-400">Junte-se a nós e comece a rastrear resultados.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="name" value="Nome Completo" />

                <div class="mt-1">
                    <TextInput
                        id="name"
                        type="text"
                        class="block w-full"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Como podemos te chamar?"
                    />
                </div>

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Seu melhor E-mail" />

                <div class="mt-1">
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full"
                        v-model="form.email"
                        required
                        autocomplete="username"
                        placeholder="seu@trabalho.com"
                    />
                </div>

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <InputLabel for="password" value="Senha" />
                    <div class="mt-1">
                        <TextInput
                            id="password"
                            type="password"
                            class="block w-full"
                            v-model="form.password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />
                    </div>
                </div>

                <div>
                    <InputLabel for="password_confirmation" value="Confirmar Senha" />
                    <div class="mt-1">
                        <TextInput
                            id="password_confirmation"
                            type="password"
                            class="block w-full"
                            v-model="form.password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />
                    </div>
                </div>
            </div>
            
            <div v-if="form.errors.password || form.errors.password_confirmation" class="mt-2">
                <InputError :message="form.errors.password" />
                <InputError :message="form.errors.password_confirmation" />
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full"
                    :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                    :disabled="form.processing"
                >
                    Criar minha conta
                </PrimaryButton>
            </div>

            <div class="text-center pt-4 border-t border-white/5">
                <p class="text-sm text-slate-400">
                    Já possui uma conta?
                    <Link
                        :href="route('login')"
                        class="font-bold text-blue-400 hover:text-blue-300 transition-colors ml-1"
                    >
                        Entrar agora
                    </Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
