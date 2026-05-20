<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface Student {
    id: number;
    name: string;
    student_number: string;
}

interface Course {
    id: number;
    title: string;
    code: string;
    teacher?: { name: string };
    department?: { name: string };
}

defineProps<{
    student: Student;
    course: Course;
    enrollment: {
        status: string;
        attendance_percent: number;
        grade?: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Students', href: '/students' }];
</script>

<template>
    <Head title="Course Access" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div>
                <h1 class="text-2xl font-semibold">Enrollment access granted</h1>
                <p class="text-muted-foreground">This page is protected by the custom EnsureEnrolled middleware.</p>
            </div>

            <div class="rounded-xl border p-4">
                <h2 class="text-xl font-semibold">{{ course.title }} ({{ course.code }})</h2>
                <p>Student: {{ student.name }} · {{ student.student_number }}</p>
                <p>Teacher: {{ course.teacher?.name }}</p>
                <p>Department: {{ course.department?.name }}</p>
                <p>Status: {{ enrollment.status }}</p>
                <p>Attendance: {{ enrollment.attendance_percent }}%</p>
                <p>Grade: {{ enrollment.grade ?? 'not graded' }}</p>
            </div>

            <Link class="text-primary underline" :href="route('students.show', student.id)">Back to student</Link>
        </div>
    </AppLayout>
</template>
