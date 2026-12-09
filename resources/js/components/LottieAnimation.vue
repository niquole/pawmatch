<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue';
import lottie from 'lottie-web';

const container = ref<HTMLElement | null>(null);

let animation: ReturnType<typeof lottie.loadAnimation> | null = null;

onMounted(() => {
    if (!container.value) return;

    animation = lottie.loadAnimation({
        container: container.value,
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: '/animations/cat-playing.json',
    });
});

onBeforeUnmount(() => {
    animation?.destroy();
});
</script>

<template>
    <div ref="container"></div>
</template>