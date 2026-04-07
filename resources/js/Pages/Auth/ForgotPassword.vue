<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Recuperar Senha - Social Tracker" />

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-white">Esqueceu a senha?</h1>
            <p class="mt-2 text-sm text-slate-400">
                Sem problemas! Informe seu e-mail e enviaremos um link para você escolher uma nova senha.
            </p>
        </div>

        <div v-if="status" class="mb-4 rounded-xl bg-emerald-500/10 p-4 text-sm font-medium text-emerald-400 border border-emerald-500/20">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="email" value="Seu E-mail de cadastro" />

                <div class="mt-1">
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

            <div class="pt-2">
                <PrimaryButton
                    class="w-full"
                    :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                    :disabled="form.processing"
                >
                    Enviar Link de Recuperação
                </PrimaryButton>
            </div>

            <div class="text-center pt-4 border-t border-white/5">
                <Link
                    :href="route('login')"
                    class="text-sm font-semibold text-blue-400 hover:text-blue-300 transition-colors"
                >
                    Voltar para o Login
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
