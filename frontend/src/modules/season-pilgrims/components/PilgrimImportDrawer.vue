<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { Download, Upload } from 'lucide-vue-next'

import AppFormDrawer from '@/shared/components/AppFormDrawer.vue'
import AppSelect, { type AppSelectOption } from '@/shared/components/AppSelect.vue'
import { useCaptureOnOpen, useFormDirty } from '@/shared/composables/useFormDirty'

import type { PilgrimImportResult } from '../types/pilgrims'
import type { Season } from '../types/seasons'

const props = defineProps<{
  open: boolean
  seasons: Season[]
  submitting: boolean
  result: PilgrimImportResult | null
}>()

const emit = defineEmits<{
  close: []
  submit: [payload: { seasonId: number; file: File }]
  'download-template': []
  'download-errors': []
}>()

const { t } = useI18n()

const seasonId = ref<number | ''>('')
const file = ref<File | null>(null)
const fileInput = ref<HTMLInputElement | null>(null)
const localError = ref('')

const writableSeasonOptions = computed<AppSelectOption[]>(() =>
  props.seasons
    .filter((season) => season.status !== 'closed')
    .map((season) => ({
      value: season.id,
      label: `${season.name} (${season.code})`,
      hint: t(`seasons.status.${season.status}`),
    })),
)

const dirtyState = computed(() => ({
  seasonId: seasonId.value,
  fileName: file.value?.name ?? '',
}))
const { dirty, capture, reset: resetDirty } = useFormDirty(() => dirtyState.value)
useCaptureOnOpen(() => props.open, capture, {
  onClose: () => resetDirty(),
})

watch(
  () => props.open,
  (open) => {
    if (!open) return
    seasonId.value = ''
    file.value = null
    localError.value = ''
    if (fileInput.value) fileInput.value.value = ''
  },
)

function onOpenUpdate(value: boolean): void {
  if (!value) emit('close')
}

function onFileChange(event: Event): void {
  const input = event.target as HTMLInputElement
  file.value = input.files?.[0] ?? null
}

function onSubmit(): void {
  localError.value = ''
  if (seasonId.value === '') {
    localError.value = t('pilgrims.import.missingSeason')
    return
  }
  if (!file.value) {
    localError.value = t('pilgrims.import.missingFile')
    return
  }
  emit('submit', { seasonId: Number(seasonId.value), file: file.value })
}
</script>

<template>
  <AppFormDrawer
    :open="open"
    :title="t('pilgrims.import.title')"
    :description="t('pilgrims.import.subtitle')"
    size="lg"
    :dirty="dirty"
    :submitting="submitting"
    :cancel-label="t('pilgrims.cancel')"
    :submit-label="submitting ? t('pilgrims.import.submitting') : t('pilgrims.import.submit')"
    :submit-disabled="submitting || writableSeasonOptions.length === 0"
    @update:open="onOpenUpdate"
    @close="emit('close')"
    @submit="onSubmit"
  >
    <p
      v-if="writableSeasonOptions.length === 0"
      class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-900"
    >
      {{ t('pilgrims.import.noWritableSeason') }}
    </p>

    <label class="app-field">
      <span class="app-field__label">{{ t('pilgrims.import.season') }}</span>
      <AppSelect
        :model-value="seasonId === '' ? '' : seasonId"
        :options="writableSeasonOptions"
        :placeholder="t('pilgrims.import.seasonPlaceholder')"
        :disabled="submitting || writableSeasonOptions.length === 0"
        @update:model-value="seasonId = $event === '' ? '' : Number($event)"
      />
      <span class="text-xs text-brand-text-muted">{{ t('pilgrims.import.seasonHint') }}</span>
    </label>

    <div class="flex flex-wrap gap-2">
      <button
        type="button"
        class="inline-flex h-11 items-center gap-2 rounded-xl border border-brand-border px-4 text-sm font-semibold text-brand-text"
        :disabled="submitting"
        @click="emit('download-template')"
      >
        <Download class="h-4 w-4" />
        {{ t('pilgrims.import.downloadTemplate') }}
      </button>
    </div>

    <label class="app-field">
      <span class="app-field__label">{{ t('pilgrims.import.chooseFile') }}</span>
      <input
        ref="fileInput"
        type="file"
        accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
        class="block w-full text-sm"
        :disabled="submitting"
        @change="onFileChange"
      />
      <span class="text-xs text-brand-text-muted">{{ t('pilgrims.import.fileHint') }}</span>
      <span v-if="file" class="mt-1 block text-xs text-brand-text">{{ file.name }}</span>
    </label>

    <p
      v-if="localError"
      class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"
    >
      {{ localError }}
    </p>

    <section
      v-if="result"
      class="space-y-3 rounded-2xl border border-brand-border bg-brand-bg p-4 text-sm"
    >
      <p class="font-semibold text-brand-text">
        <template v-if="result.failed_count === 0">
          {{
            t('pilgrims.import.success', {
              imported: result.imported_count,
              total: result.total_rows,
            })
          }}
        </template>
        <template v-else>
          {{
            t('pilgrims.import.partial', {
              imported: result.imported_count,
              failed: result.failed_count,
            })
          }}
        </template>
      </p>

      <div v-if="result.errors.length" class="space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h3 class="font-semibold text-brand-text">{{ t('pilgrims.import.failedTitle') }}</h3>
          <button
            type="button"
            class="inline-flex h-9 items-center gap-2 rounded-xl border border-brand-border px-3 text-xs font-semibold"
            @click="emit('download-errors')"
          >
            <Upload class="h-3.5 w-3.5" />
            {{ t('pilgrims.import.downloadErrors') }}
          </button>
        </div>
        <ul class="max-h-48 space-y-1 overflow-auto text-xs text-brand-text-secondary">
          <li v-for="error in result.errors" :key="`${error.row}-${error.code}`">
            {{ t('pilgrims.import.row', { n: error.row }) }} — {{ error.message }}
            <span class="text-brand-text-muted">({{ error.code }})</span>
          </li>
        </ul>
      </div>
    </section>
  </AppFormDrawer>
</template>
