import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

export function useConfirmationModal() {
    const isModalOpen = ref(false);
    const modalConfig = ref({});
    const isLoading = ref(false);

    const openModal = (config) => {
        modalConfig.value = {
            type: 'delete',
            title: 'Confirm Action',
            subtitle: '',
            message: 'Are you sure you want to proceed?',
            additionalInfo: '',
            confirmButtonText: 'Confirm',
            requireInput: false,
            confirmationText: 'DELETE',
            onConfirm: null,
            ...config
        };
        isModalOpen.value = true;
    };

    const closeModal = () => {
        isModalOpen.value = false;
        isLoading.value = false;
        modalConfig.value = {};
    };

    const confirmAction = async () => {
        if (modalConfig.value.onConfirm) {
            isLoading.value = true;
            try {
                await modalConfig.value.onConfirm();
                closeModal();
            } catch (error) {
                console.error('Action failed:', error);
                isLoading.value = false;
            }
        }
    };

    // Predefined modal configurations
    const deleteModal = (itemName, itemType = 'item', onConfirm) => {
        openModal({
            type: 'delete',
            title: `Delete ${itemType}`,
            subtitle: `This action cannot be undone`,
            message: `Are you sure you want to delete "${itemName}"? This will permanently remove all associated data.`,
            additionalInfo: 'This action cannot be undone and will remove all associated data.',
            confirmButtonText: 'Delete',
            requireInput: true,
            confirmationText: 'DELETE',
            onConfirm
        });
    };

    const suspendModal = (itemName, itemType = 'item', onConfirm) => {
        openModal({
            type: 'suspend',
            title: `Suspend ${itemType}`,
            subtitle: 'Temporarily disable access',
            message: `Are you sure you want to suspend "${itemName}"? This will temporarily disable access to the system.`,
            additionalInfo: 'The account can be reactivated later if needed.',
            confirmButtonText: 'Suspend',
            requireInput: false,
            onConfirm
        });
    };

    const activateModal = (itemName, itemType = 'item', onConfirm) => {
        openModal({
            type: 'activate',
            title: `Activate ${itemType}`,
            subtitle: 'Restore full access',
            message: `Are you sure you want to activate "${itemName}"? This will restore full access to the system.`,
            additionalInfo: 'The account will have full functionality restored.',
            confirmButtonText: 'Activate',
            requireInput: false,
            onConfirm
        });
    };

    // Helper functions for common actions
    const deleteSchool = (schoolId, schoolName) => {
        deleteModal(schoolName, 'School', () => {
            return new Promise((resolve, reject) => {
                router.delete(route('landlord.schools.destroy', schoolId), {
                    onSuccess: () => resolve(),
                    onError: (errors) => reject(errors)
                });
            });
        });
    };

    const suspendSchool = (schoolId, schoolName) => {
        suspendModal(schoolName, 'School', () => {
            return new Promise((resolve, reject) => {
                router.post(route('landlord.schools.suspend', schoolId), {}, {
                    onSuccess: () => resolve(),
                    onError: (errors) => reject(errors)
                });
            });
        });
    };

    const activateSchool = (schoolId, schoolName) => {
        activateModal(schoolName, 'School', () => {
            return new Promise((resolve, reject) => {
                router.post(route('landlord.schools.activate', schoolId), {}, {
                    onSuccess: () => resolve(),
                    onError: (errors) => reject(errors)
                });
            });
        });
    };

    return {
        isModalOpen,
        modalConfig,
        isLoading,
        openModal,
        closeModal,
        confirmAction,
        deleteModal,
        suspendModal,
        activateModal,
        deleteSchool,
        suspendSchool,
        activateSchool
    };
}

