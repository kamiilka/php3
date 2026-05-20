<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Student {
    id: number;
    name: string;
    email: string;
    student_number: string;
    year: number;
    grade_average: string;
    department?: {
        name: string;
        faculty?: { name: string };
    };
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

const props = defineProps<{
    students: {
        data: Student[];
        links: PaginationLink[];
    };
    filters: {
        search?: string;
    };
}>();

const page = usePage<SharedData>();
const search = ref(props.filters.search ?? '');

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Students', href: '/students' }];

let timeout: ReturnType<typeof setTimeout>;
watch(search, (value) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(route('students.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});
</script>

<template>
    <Head title="Students" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div v-if="page.props.flash.success" class="rounded-lg border border-green-200 bg-green-50 p-3 text-green-700">
                {{ page.props.flash.success }}
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Students</h1>
                    <p class="text-muted-foreground">Paginated list rendered through Inertia props.</p>
                </div>
                <Link class="rounded-md bg-primary px-4 py-2 text-primary-foreground" :href="route('students.create')">Create student</Link>
            </div>

            <input v-model="search" class="w-full rounded-md border bg-background px-3 py-2" placeholder="Search by name, email or student number" />

            <div class="overflow-hidden rounded-xl border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="p-3">Student</th>
                            <th class="p-3">Department</th>
                            <th class="p-3">Year</th>
                            <th class="p-3">Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="student in students.data" :key="student.id" class="border-t">
                            <td class="p-3">
                                <Link class="font-medium text-primary underline" :href="route('students.show', student.id)">
                                    {{ student.name }}
                                </Link>
                                <div class="text-muted-foreground">{{ student.student_number }} · {{ student.email }}</div>
                            </td>
                            <td class="p-3">{{ student.department?.name }}</td>
                            <td class="p-3">{{ student.year }}</td>
                            <td class="p-3">{{ student.grade_average }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="link in students.links"
                    :key="link.label"
                    class="rounded border px-3 py-1 text-sm"
                    :class="{ 'bg-primary text-primary-foreground': link.active, 'pointer-events-none opacity-50': !link.url }"
                    :href="link.url ?? '#'"
                    v-html="link.label"
                />
            </div>
        </div>
    </AppLayout>
</template>
