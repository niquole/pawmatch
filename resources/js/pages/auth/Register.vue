
<script setup lang="ts">
import { ref } from 'vue';
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/register';

const selectedRole = ref<'adopter' | 'provider'>('adopter');

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Join PawMatch and help pets find their forever homes.',
    },
});
</script>

<template>
    <Head title="Register" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="name">Full name</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    autocomplete="name"
                    placeholder="Your name"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-3">
                <Label>I want to...</Label>

                <div class="grid grid-cols-2 gap-3">
                    <label
                        class="flex cursor-pointer flex-col gap-1 rounded-lg border p-4"
                        :class="selectedRole === 'adopter' ? 'border-primary bg-primary/5' : 'border-border'"
                    >
                        <input
                            v-model="selectedRole"
                            type="radio"
                            name="role"
                            value="adopter"
                            class="sr-only"
                        />
                        <span class="font-medium">Adopt a pet</span>
                        <span class="text-sm text-muted-foreground">
                            Find your new best friend.
                        </span>
                    </label>

                    <label
                        class="flex cursor-pointer flex-col gap-1 rounded-lg border p-4"
                        :class="selectedRole === 'provider' ? 'border-primary bg-primary/5' : 'border-border'"
                    >
                        <input
                            v-model="selectedRole"
                            type="radio"
                            name="role"
                            value="provider"
                            class="sr-only"
                        />
                        <span class="font-medium">List a pet</span>
                        <span class="text-sm text-muted-foreground">
                            Help a pet find a home.
                        </span>
                    </label>
                </div>

                <InputError :message="errors.role" />
            </div>

            <div v-if="selectedRole === 'provider'" class="grid gap-2">
                <Label for="provider_type">What describes you best?</Label>

                <select
                    id="provider_type"
                    name="provider_type"
                    required
                    class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm"
                >
                    <option value="individual">Individual</option>
                    <option value="foster">Foster</option>
                    <option value="shelter">Animal shelter</option>
                    <option value="organization">Organization</option>
                </select>

                <InputError :message="errors.provider_type" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirm password</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm password"
                />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                :disabled="processing"
            >
                <Spinner v-if="processing" />
                Create account
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Already have an account?
            <TextLink href="/login">Log in</TextLink>
        </div>
    </Form>
</template>
