<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Department {
    id: number;
    name: string;
    faculty?: { name: string };
}

defineProps<{
    departments: Department[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Students', href: '/students' },
    { title: 'Create', href: '/students/create' },
];

const form = useForm({
    department_id: '',
    name: '',
    email: '',
    student_number: '',
    year: 1,
    grade_average: 0,
    active: true,
});

const submit = () => {
    form.post(route('students.store'));
};
</script>

<template>
    <Head title="Create Student" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <form class="mx-auto max-w-2xl space-y-4 p-4" @submit.prevent="submit">
            <div>
                <h1 class="text-2xl font-semibold">Create student</h1>
                <p class="text-muted-foreground">The form is submitted with Inertia useForm().</p>
            </div>

            <label class="block">
                <span class="text-sm font-medium">Department</span>
                <select v-model="form.department_id" class="mt-1 w-full rounded-md border bg-background px-3 py-2">
                    <option value="">Select department</option>
                    <option v-for="department in departments" :key="department.id" :value="department.id">
                        {{ department.name }} · {{ department.faculty?.name }}
                    </option>
                </select>
                <p v-if="form.errors.department_id" class="text-sm text-destructive">{{ form.errors.department_id }}</p>
            </label>

            <label class="block">
                <span class="text-sm font-medium">Name</span>
                <input v-model="form.name" class="mt-1 w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
            </label>

            <label class="block">
                <span class="text-sm font-medium">Email</span>
                <input v-model="form.email" type="email" class="mt-1 w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.email" class="text-sm text-destructive">{{ form.errors.email }}</p>
            </label>

            <div class="grid gap-4 sm:grid-cols-3">
                <label class="block">
                    <span class="text-sm font-medium">Student number</span>
                    <input v-model="form.student_number" class="mt-1 w-full rounded-md border bg-background px-3 py-2" />
                    <p v-if="form.errors.student_number" class="text-sm text-destructive">{{ form.errors.student_number }}</p>
                </label>

                <label class="block">
                    <span class="text-sm font-medium">Year</span>
                    <input v-model="form.year" type="number" min="1" max="6" class="mt-1 w-full rounded-md border bg-background px-3 py-2" />
                    <p v-if="form.errors.year" class="text-sm text-destructive">{{ form.errors.year }}</p>
                </label>

                <label class="block">
                    <span class="text-sm font-medium">Average</span>
                    <input v-model="form.grade_average" type="number" min="0" max="100" step="0.01" class="mt-1 w-full rounded-md border bg-background px-3 py-2" />
                    <p v-if="form.errors.grade_average" class="text-sm text-destructive">{{ form.errors.grade_average }}</p>
                </label>
            </div>

            <label class="flex items-center gap-2">
                <input v-model="form.active" type="checkbox" />
                <span>Active student</span>
            </label>

            <div class="flex gap-2">
                <button class="rounded-md bg-primary px-4 py-2 text-primary-foreground" :disabled="form.processing">Save</button>
                <Link class="rounded-md border px-4 py-2" :href="route('students.index')">Cancel</Link>
            </div>
        </form>
    </AppLayout>
</template>
