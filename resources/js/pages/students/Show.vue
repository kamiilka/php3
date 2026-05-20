<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';

interface Course {
    id: number;
    title: string;
    code: string;
    pivot: {
        grade?: string;
        attendance_percent: number;
        status: string;
    };
    teacher?: { name: string };
}

interface Student {
    id: number;
    name: string;
    email: string;
    student_number: string;
    year: number;
    department?: {
        name: string;
        faculty?: { name: string };
    };
    courses: Course[];
}

const props = defineProps<{
    student: Student;
    availableCourses: {
        id: number;
        title: string;
        code: string;
    }[];
    gradeSummary: {
        average: number;
        ects: string;
        status: string;
    };
}>();

const page = usePage<SharedData>();
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Students', href: '/students' },
    { title: props.student.name, href: `/students/${props.student.id}` },
];

const queueTranscript = () => {
    router.post(route('students.transcript', props.student.id), {}, { preserveScroll: true });
};

const enrollmentForm = useForm({
    course_id: '',
});

const enroll = () => {
    enrollmentForm.post(route('students.courses.store', props.student.id), { preserveScroll: true });
};
</script>

<template>
    <Head :title="student.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div v-if="page.props.flash.success" class="rounded-lg border border-green-200 bg-green-50 p-3 text-green-700">
                {{ page.props.flash.success }}
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ student.name }}</h1>
                    <p class="text-muted-foreground">{{ student.student_number }} · {{ student.email }}</p>
                </div>
                <button class="rounded-md bg-primary px-4 py-2 text-primary-foreground" @click="queueTranscript">Queue transcript job</button>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border p-4">
                    <p class="text-sm text-muted-foreground">Average</p>
                    <p class="text-3xl font-semibold">{{ gradeSummary.average }}</p>
                </div>
                <div class="rounded-xl border p-4">
                    <p class="text-sm text-muted-foreground">ECTS</p>
                    <p class="text-3xl font-semibold">{{ gradeSummary.ects }}</p>
                </div>
                <div class="rounded-xl border p-4">
                    <p class="text-sm text-muted-foreground">Status</p>
                    <p class="text-lg font-semibold">{{ gradeSummary.status }}</p>
                </div>
            </div>

            <div class="rounded-xl border p-4">
                <h2 class="mb-3 text-xl font-semibold">Academic profile</h2>
                <p>Department: {{ student.department?.name }}</p>
                <p>Faculty: {{ student.department?.faculty?.name }}</p>
                <p>Year: {{ student.year }}</p>
            </div>

            <div class="rounded-xl border p-4">
                <h2 class="mb-3 text-xl font-semibold">Courses</h2>
                <form v-if="availableCourses.length" class="mb-4 flex gap-2" @submit.prevent="enroll">
                    <select v-model="enrollmentForm.course_id" class="w-full rounded-md border bg-background px-3 py-2">
                        <option value="">Select course to enroll</option>
                        <option v-for="course in availableCourses" :key="course.id" :value="course.id">
                            {{ course.title }} ({{ course.code }})
                        </option>
                    </select>
                    <button class="rounded-md border px-4 py-2" :disabled="enrollmentForm.processing">Enroll</button>
                </form>
                <div class="space-y-3">
                    <Link
                        v-for="course in student.courses"
                        :key="course.id"
                        class="block rounded-lg border p-3 hover:bg-muted"
                        :href="route('students.courses.show', [student.id, course.id])"
                    >
                        <div class="font-medium">{{ course.title }} ({{ course.code }})</div>
                        <div class="text-sm text-muted-foreground">
                            {{ course.teacher?.name }} · grade {{ course.pivot.grade ?? 'not graded' }} · attendance
                            {{ course.pivot.attendance_percent }}%
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
