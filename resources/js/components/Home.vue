<template>
    <div>
        <h1>Hello Vue with Laravel!</h1>
        <button @click="count++">
            Clicked {{ count }} times
        </button>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const count = ref(0);
</script>