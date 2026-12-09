
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Καλώς ήρθες ξανά!',
        description: 'Συνδέσου στον λογαριασμό σου στο PawMatch.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Σύνδεση" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <!-- Email -->
            <div class="grid gap-2">
                <Label for="email" class="font-semibold text-paw-slate">
                    Email
                </Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="hello@example.com"
                    class="rounded-xl border-paw-beige bg-white focus-visible:ring-paw-pink"
                />
                <InputError :message="errors.email" />
            </div>

            <!-- Password -->
            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password" class="font-semibold text-paw-slate">
                        Κωδικός πρόσβασης
                    </Label>

                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm text-paw-slate underline decoration-paw-pink underline-offset-4"
                        :tabindex="5"
                    >
                        Ξέχασες τον κωδικό;
                    </TextLink>
                </div>

                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Ο κωδικός σου"
                />
                <InputError :message="errors.password" />
            </div>

            <!-- Remember me -->
            <div class="flex items-center">
                <Label for="remember" class="flex items-center gap-3 text-paw-slate">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Να με θυμάσαι</span>
                </Label>
            </div>

            <!-- Submit -->
            <Button
                type="submit"
                class="mt-2 h-12 w-full rounded-xl bg-paw-pink font-semibold text-paw-slate shadow-sm transition-all hover:bg-paw-pink/80 hover:shadow-md"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                <span v-else>Σύνδεση</span>
            </Button>
        </div>

        <!-- Register link -->
        <div class="text-center text-sm text-paw-slate">
            Δεν έχεις λογαριασμό;
            <TextLink
                href="/register"
                class="font-bold text-paw-slate underline decoration-paw-pink decoration-2 underline-offset-4"
            >
                Εγγραφή
            </TextLink>
        </div>
    </Form>
</template>
