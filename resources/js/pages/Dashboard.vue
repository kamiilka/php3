<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface Stats {
    faculties: number;
    departments: number;
    teachers: number;
    courses: number;
    students: number;
}

interface Student {
    id: number;
    name: string;
    student_number: string;
    department?: { name: string };
}

interface Course {
    id: number;
    title: string;
    code: string;
    students_count: number;
}

defineProps<{
    stats: Stats;
    recentStudents: Student[];
    popularCourses: Course[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="grid gap-4 md:grid-cols-5">
                <div v-for="(value, key) in stats" :key="key" class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <p class="text-sm capitalize text-muted-foreground">{{ key }}</p>
                    <p class="mt-2 text-3xl font-semibold">{{ value }}</p>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-xl font-semibold">Recent students</h2>
                        <Link class="text-sm text-primary underline" :href="route('students.index')">View all</Link>
                    </div>
                    <div class="space-y-3">
                        <Link
                            v-for="student in recentStudents"
                            :key="student.id"
                            class="block rounded-lg border p-3 hover:bg-muted"
                            :href="route('students.show', student.id)"
                        >
                            <div class="font-medium">{{ student.name }}</div>
                            <div class="text-sm text-muted-foreground">{{ student.student_number }} · {{ student.department?.name }}</div>
                        </Link>
                    </div>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <h2 class="mb-4 text-xl font-semibold">Popular courses</h2>
                    <div class="space-y-3">
                        <div v-for="course in popularCourses" :key="course.id" class="rounded-lg border p-3">
                            <div class="font-medium">{{ course.title }}</div>
                            <div class="text-sm text-muted-foreground">{{ course.code }} · {{ course.students_count }} enrolled</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
