<script setup lang="ts">
import logo from '@/assets/logo.svg';
import { login } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submitForm() {
    form.submit(login());
}

const isPasswordVisible = ref(false);

function togglePasswordVisibility() {
    isPasswordVisible.value = !isPasswordVisible.value;
}

</script>

<template>
    <main class="flex items-center justify-center min-h-screen bg-[#F9FAFB]">
        <div class="min-w-md">
            <div class="flex justify-center mb-12">
                <img :src="logo" alt="logo">
            </div>
            <h1 class="text-5xl font-bold mb-6 text-slate-800">Sign in</h1>
            <p class="text-[#718096] text-lg">Login to your designated account from here</p>
            <form class="mt-6 space-y-8" @submit.prevent="submitForm">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-[#718096]" for="email">E-mail</label>
                    <input class="border border-gray-300 px-3 py-2 w-full rounded-lg" type="email" id="email"
                        name="email" placeholder="Enter your e-mail" required v-model="form.email">
                </div>
                <div class="space-y-2 relative">
                    <label class="block text-sm font-medium text-[#718096]" for="password">Password</label>
                    <div class="relative inset-y-0 right-0">
                        <input class="border border-gray-300 px-3 py-2 w-full rounded-lg" :type="isPasswordVisible ? 'text' : 'password'" id="password"
                            name="password" placeholder="Enter your password" required v-model="form.password">
                        <button type="button" @click="togglePasswordVisibility"
                            class="my-1 pl-2 border-l mx-2 border-slate-300 absolute inset-y-0 right-3 flex items-center cursor-pointer">
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.28126 12.5C9.28126 13.1962 9.55783 13.8639 10.0501 14.3562C10.5424 14.8484 11.2101 15.125 11.9063 15.125C12.6025 15.125 13.2701 14.8484 13.7624 14.3562C14.2547 13.8639 14.5313 13.1962 14.5313 12.5C14.5313 11.8038 14.2547 11.1361 13.7624 10.6438C13.2701 10.1516 12.6025 9.875 11.9063 9.875C11.2101 9.875 10.5424 10.1516 10.0501 10.6438C9.55783 11.1361 9.28126 11.8038 9.28126 12.5ZM22.0828 11.8953C19.861 7.21484 16.5024 4.85938 12 4.85938C7.49533 4.85938 4.13908 7.21484 1.9172 11.8977C1.82808 12.0864 1.78186 12.2925 1.78186 12.5012C1.78186 12.7099 1.82808 12.916 1.9172 13.1047C4.13908 17.7852 7.49767 20.1406 12 20.1406C16.5047 20.1406 19.861 17.7852 22.0828 13.1023C22.2633 12.7227 22.2633 12.282 22.0828 11.8953ZM11.9063 16.625C9.62814 16.625 7.78126 14.7781 7.78126 12.5C7.78126 10.2219 9.62814 8.375 11.9063 8.375C14.1844 8.375 16.0313 10.2219 16.0313 12.5C16.0313 14.7781 14.1844 16.625 11.9063 16.625Z"
                                    fill="#718096" />
                            </svg>
                        </button>
                    </div>

                </div>
                <div class="flex items-center justify-between text-sm text-[#718096]">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="w-3.5 h-3.5 text-primary bg-slate-200 border-gray-200 rounded-md"
                            v-model="form.remember">
                        <label for="remember" class="ml-2">Remember me</label>
                    </div>
                    <div>
                        <a href="#" class="text-primary underline ">Forgot Password?</a>
                    </div>
                </div>
                <button class="w-full bg-primary text-white py-2 rounded-lg text-xl font-semibold" type="submit">Sign
                    in</button>
            </form>
        </div>
    </main>
</template>

<style></style>
