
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
        title: 'Καλώς ήρθες στο PawMatch!',
        description: 'Βρες το κατοικίδιο που σου ταιριάζει ή βοήθησε ένα ζωάκι να βρει το νέο του σπίτι.',
    },
});
</script>

<template>
    <Head title="Εγγραφή" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-5">

            <!-- Introduction -->
            <!-- <div class="rounded-2xl bg-paw-peach p-4 text-center">
                <p class="font-accent font-display text-xl font-semibold text-paw-slate">
                    Ξεκινάμε;
                </p>
                <p class="mt-1 text-sm text-paw-slate/80">
                    Γίνε μέλος της παρέας του PawMatch!
                </p>
            </div> -->

            <!-- Full name -->
            <div class="grid gap-2">
                <Label for="name" class="font-semibold text-paw-slate">
                    Ονοματεπώνυμο
                </Label>

                <Input
                    id="name"
                    name="name"
                    required
                    autocomplete="name"
                    placeholder="Πώς σε λένε;"
                    class="rounded-xl border-paw-beige bg-white focus-visible:ring-paw-pink"
                />

                <InputError :message="errors.name" />
            </div>
<div class="pointer-events-none absolute bottom-4 right-4 z-0 w-40">
    <LottieAnimation />
</div>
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
                    autocomplete="email"
                    placeholder="hello@example.com"
                    class="rounded-xl border-paw-beige bg-white focus-visible:ring-paw-pink"
                />

                <InputError :message="errors.email" />
            </div>

            <!-- Role selection -->
            <div class="grid gap-3">
                <Label class="font-semibold text-paw-slate">
                    Τι θα ήθελες να κάνεις;
                </Label>

                <div class="grid grid-cols-2 gap-3">

                    <!-- Adopter -->
                    <label
                        class="flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 p-4 text-center transition-all hover:-translate-y-1 hover:shadow-md"
                        :class="selectedRole === 'adopter'
                            ? 'border-paw-pink bg-paw-pink/20 shadow-sm'
                            : 'border-paw-beige bg-white'"
                    >
                        <input
                            v-model="selectedRole"
                            type="radio"
                            name="role"
                            value="adopter"
                            class="sr-only"
                        />

                        <span class="font-display font-semibold text-paw-slate">
                            Θέλω να υιοθετήσω
                        </span>

                        <span class="text-xs text-paw-slate/70">
                            Να βρω τον νέο μου καλύτερο φίλο.
                        </span>
                    </label>

                    <!-- Provider -->
                    <label
                        class="flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 p-4 text-center transition-all hover:-translate-y-1 hover:shadow-md"
                        :class="selectedRole === 'provider'
                            ? 'border-paw-sage bg-paw-sage/30 shadow-sm'
                            : 'border-paw-beige bg-white'"
                    >
                        <input
                            v-model="selectedRole"
                            type="radio"
                            name="role"
                            value="provider"
                            class="sr-only"
                        />

                        <span class="font-display font-semibold text-paw-slate">
                            Θέλω να ανεβάσω αγγελία
                        </span>

                        <span class="text-xs text-paw-slate/70">
                            Να βρω ένα σπίτι για ένα ζωάκι.
                        </span>
                    </label>

                </div>

                <InputError :message="errors.role" />
            </div>

            <!-- Provider type -->
            <div v-if="selectedRole === 'provider'" class="grid gap-2">
                <Label for="provider_type" class="font-semibold text-paw-slate">
                    Ποιος είναι ο ρόλος σου;
                </Label>

                <select
                    id="provider_type"
                    name="provider_type"
                    required
                    class="h-11 w-full rounded-xl border border-paw-beige bg-white px-3 text-sm text-paw-slate focus:outline-none focus:ring-2 focus:ring-paw-pink"
                >
                    <option value="individual">Ιδιώτης</option>
                    <option value="foster">Ανάδοχος / Φιλοξενία</option>
                    <option value="shelter">Φιλοζωικό καταφύγιο</option>
                    <option value="organization">Οργάνωση</option>
                </select>

                <InputError :message="errors.provider_type" />
            </div>

            <!-- Password -->
            <div class="grid gap-2">
                <Label for="password" class="font-semibold text-paw-slate">
                    Κωδικός πρόσβασης
                </Label>

                <PasswordInput
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Δημιούργησε έναν κωδικό"
                />

                <InputError :message="errors.password" />
            </div>

            <!-- Confirm password -->
            <div class="grid gap-2">
                <Label for="password_confirmation" class="font-semibold text-paw-slate">
                    Επιβεβαίωση κωδικού
                </Label>

                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Πληκτρολόγησε ξανά τον κωδικό"
                />
            </div>

            <!-- Submit button -->
            <Button
                type="submit"
                class="mt-2 h-12 w-full rounded-xl bg-paw-pink font-display text-base font-semibold text-paw-slate shadow-sm transition-all hover:bg-paw-pink/80 hover:shadow-md"
                :disabled="processing"
            >
                <Spinner v-if="processing" />
                <span v-else>Δημιουργία λογαριασμού</span>
            </Button>
        </div>

        <!-- Login link -->
        <div class="text-center text-sm text-paw-slate">
            Έχεις ήδη λογαριασμό;

            <TextLink
                href="/login"
                class="font-bold text-paw-slate underline decoration-paw-pink decoration-2 underline-offset-4"
            >
                Σύνδεση
            </TextLink>
        </div>
    </Form>
</template>
