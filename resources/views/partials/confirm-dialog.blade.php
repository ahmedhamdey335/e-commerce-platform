<dialog id="app-confirm-dialog" closedby="any" aria-labelledby="app-confirm-dialog-title"
        class="w-full rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 text-gray-900 dark:text-gray-100 shadow-2xl">
    <h2 id="app-confirm-dialog-title" data-confirm-dialog-title class="text-lg font-bold text-gray-900 dark:text-white">
        Confirm action
    </h2>
    <p data-confirm-dialog-message class="mt-2 text-sm text-gray-600 dark:text-gray-300">
        Are you sure you want to proceed?
    </p>
    <form method="dialog" class="mt-6 flex items-center justify-end gap-3">
        <button value="cancel" autofocus
                class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
            Cancel
        </button>
        <button value="confirm" data-confirm-dialog-accept
                class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition-colors">
            Confirm
        </button>
    </form>
</dialog>
