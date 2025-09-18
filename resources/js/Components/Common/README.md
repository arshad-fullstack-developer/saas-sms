# Confirmation Modal System

A reusable modal system for delete, suspend, and other confirmation actions across all modules.

## Components

### ConfirmationModal.vue
A beautiful, customizable modal component with different types and configurations.

### useConfirmationModal.js
A composable that provides easy-to-use functions for common modal operations.

## Usage

### Basic Setup

```vue
<template>
    <!-- Your component content -->
    
    <!-- Add the modal component -->
    <ConfirmationModal
        :is-open="isModalOpen"
        :type="modalConfig.type"
        :title="modalConfig.title"
        :subtitle="modalConfig.subtitle"
        :message="modalConfig.message"
        :additional-info="modalConfig.additionalInfo"
        :confirm-button-text="modalConfig.confirmButtonText"
        :require-input="modalConfig.requireInput"
        :confirmation-text="modalConfig.confirmationText"
        :is-loading="isLoading"
        @close="closeModal"
        @confirm="confirmAction"
    />
</template>

<script setup>
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import { useConfirmationModal } from '@/Composables/useConfirmationModal.js';

// Use the composable
const {
    isModalOpen,
    modalConfig,
    isLoading,
    closeModal,
    confirmAction,
    deleteModal,
    suspendModal,
    activateModal
} = useConfirmationModal();

// Action handlers
const handleDelete = (itemId, itemName) => {
    deleteModal(itemName, 'Item', () => {
        return new Promise((resolve, reject) => {
            router.delete(route('items.destroy', itemId), {
                onSuccess: () => resolve(),
                onError: (errors) => reject(errors)
            });
        });
    });
};
</script>
```

### Predefined Actions

The composable includes predefined actions for common operations:

```javascript
// Delete with confirmation text input
deleteModal(itemName, itemType, onConfirmCallback);

// Suspend without input requirement
suspendModal(itemName, itemType, onConfirmCallback);

// Activate without input requirement
activateModal(itemName, itemType, onConfirmCallback);
```

### Custom Modal

For custom modals, use the `openModal` function:

```javascript
openModal({
    type: 'custom',
    title: 'Custom Action',
    subtitle: 'Optional subtitle',
    message: 'Are you sure you want to proceed?',
    additionalInfo: 'This action will...',
    confirmButtonText: 'Proceed',
    requireInput: false,
    confirmationText: 'CONFIRM',
    onConfirm: () => {
        // Your custom action
    }
});
```

## Modal Types

- **delete**: Red theme with trash icon
- **suspend**: Yellow/orange theme with pause icon
- **activate**: Green theme with check icon
- **custom**: Blue theme with info icon

## Features

- ✅ Beautiful, modern design
- ✅ Different themes for different actions
- ✅ Optional text input confirmation
- ✅ Loading states
- ✅ Keyboard navigation
- ✅ Click outside to close
- ✅ Smooth animations
- ✅ Responsive design
- ✅ Reusable across all modules

## Examples for Different Modules

### Students Module
```javascript
const deleteStudent = (studentId, studentName) => {
    deleteModal(studentName, 'Student', () => {
        return new Promise((resolve, reject) => {
            router.delete(route('students.destroy', studentId), {
                onSuccess: () => resolve(),
                onError: (errors) => reject(errors)
            });
        });
    });
};
```

### Teachers Module
```javascript
const suspendTeacher = (teacherId, teacherName) => {
    suspendModal(teacherName, 'Teacher', () => {
        return new Promise((resolve, reject) => {
            router.post(route('teachers.suspend', teacherId), {}, {
                onSuccess: () => resolve(),
                onError: (errors) => reject(errors)
            });
        });
    });
};
```

### Courses Module
```javascript
const deleteCourse = (courseId, courseName) => {
    deleteModal(courseName, 'Course', () => {
        return new Promise((resolve, reject) => {
            router.delete(route('courses.destroy', courseId), {
                onSuccess: () => resolve(),
                onError: (errors) => reject(errors)
            });
        });
    });
};
```

This system eliminates code duplication and provides a consistent user experience across all modules.










