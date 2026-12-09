<script setup lang="ts">
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import LottieAnimation from '@/components/LottieAnimation.vue';

const { title = '', description = '' } = defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <AuthLayout :title="title" :description="description">
        <!-- Animated cat -->
        <div class="pointer-events-none fixed bottom-4 right-4 z-50 w-40">
            <LottieAnimation />
        </div>

        <slot />
    </AuthLayout>
</template>