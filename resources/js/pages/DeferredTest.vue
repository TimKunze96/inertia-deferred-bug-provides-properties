<script setup lang="ts">
import { Deferred } from '@inertiajs/vue3';

const { deferred_in_props, deferred_in_class } = defineProps<{
    deferred_in_props?: string;
    deferred_in_class?: string;
}>();
</script>
<template>
    <Deferred data="deferred_in_props">
        <template #fallback> I did not load yet (deferred in props) </template>
        <div>I did load! {{ deferred_in_props }}</div>
    </Deferred>
    <Deferred data="deferred_in_class">
        <template #fallback> I did not load yet (deferred in class) </template>
        <div>I did load! {{ deferred_in_class }}</div>
    </Deferred>
</template>

<style scoped></style>
