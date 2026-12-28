<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import {
  CheckCircle2,
  Download,
  FileSpreadsheet,
  Loader2,
  Sparkles,
  Upload,
  X,
} from 'lucide-vue-next'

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
  'download-failed-rows': []
}>()

const { t } = useI18n()

const seasonId = ref<number | ''>('')
const file = ref<File | null>(null)
const fileInput = ref<HTMLInputElement | null>(null)
const dropzoneRef = ref<HTMLButtonElement | null>(null)
const localError = ref('')
const dragOver = ref(false)
const showCompletion = ref(false)
const retryMode = ref(false)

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

const fileSizeLabel = computed(() => {
  if (!file.value) return ''
  const kb = file.value.size / 1024
  if (kb < 1024) return `${kb.toFixed(1)} KB`
  return `${(kb / 1024).toFixed(1)} MB`
})

const importSteps = computed(() => [
  t('pilgrims.import.steps.read'),
  t('pilgrims.import.steps.validate'),
  t('pilgrims.import.steps.write'),
])

watch(
  () => props.open,
  (open) => {
    if (!open) return
    seasonId.value = ''
    file.value = null
    localError.value = ''
    dragOver.value = false
    showCompletion.value = false
    retryMode.value = false
    if (fileInput.value) fileInput.value.value = ''
  },
)

watch(
  () => props.result,
  (result) => {
    showCompletion.value = result != null && !props.submitting
  },
)

watch(
  () => props.submitting,
  (pending, wasPending) => {
    if (wasPending && !pending && props.result) {
      showCompletion.value = true
    }
  },
)

function onOpenUpdate(value: boolean): void {
  if (!value) emit('close')
}

function pickFile(): void {
  if (props.submitting) return
  fileInput.value?.click()
}

function assignFile(next: File | null): void {
  if (!next) {
    file.value = null
    return
  }
  const name = next.name.toLowerCase()
  if (!name.endsWith('.xlsx') && !name.endsWith('.xls')) {
    localError.value = t('pilgrims.import.invalidFileType')
    file.value = null
    return
  }
  localError.value = ''
  file.value = next
}

function onFileChange(event: Event): void {
  const input = event.target as HTMLInputElement
  assignFile(input.files?.[0] ?? null)
}

function onDrop(event: DragEvent): void {
  event.preventDefault()
  dragOver.value = false
  if (props.submitting) return
  assignFile(event.dataTransfer?.files?.[0] ?? null)
}

function clearFile(): void {
  file.value = null
  if (fileInput.value) fileInput.value.value = ''
}

function onSubmit(): void {
  localError.value = ''
  showCompletion.value = false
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

function dismissCompletion(): void {
  showCompletion.value = false
}

function prepareRetryUpload(): void {
  retryMode.value = true
  showCompletion.value = false
  file.value = null
  localError.value = ''
  if (fileInput.value) fileInput.value.value = ''
  // Keep season_id from last successful/partial import when available.
  if (props.result?.season_id) {
    seasonId.value = props.result.season_id
  }
  requestAnimationFrame(() => {
    dropzoneRef.value?.scrollIntoView({ behavior: 'smooth', block: 'center' })
    dropzoneRef.value?.focus()
  })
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
        class="inline-flex h-11 items-center gap-2 rounded-xl border border-brand-border bg-brand-surface px-4 text-sm font-semibold text-brand-text transition hover:border-brand-primary/40 hover:bg-brand-bg"
        :disabled="submitting"
        @click="emit('download-template')"
      >
        <Download class="h-4 w-4 text-brand-primary" />
        {{ t('pilgrims.import.downloadTemplate') }}
      </button>
    </div>

    <div class="app-field">
      <span class="app-field__label">{{ t('pilgrims.import.chooseFile') }}</span>
      <input
        ref="fileInput"
        type="file"
        accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
        class="sr-only"
        :disabled="submitting"
        @change="onFileChange"
      />
      <div
        v-if="retryMode"
        class="mb-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-950"
      >
        <p class="font-semibold">{{ t('pilgrims.import.retryModeTitle') }}</p>
        <p class="mt-0.5 text-xs">{{ t('pilgrims.import.retryModeHint') }}</p>
      </div>
      <button
        ref="dropzoneRef"
        type="button"
        class="group relative flex w-full flex-col items-center justify-center gap-3 overflow-hidden rounded-2xl border-2 border-dashed px-5 py-8 text-center transition"
        :class="
          dragOver
            ? 'border-brand-primary bg-brand-primary/5 shadow-[0_0_0_4px_rgba(15,107,75,0.08)]'
            : file
              ? 'border-brand-primary/40 bg-[#F3F8F5]'
              : retryMode
                ? 'border-amber-300 bg-amber-50/40 hover:border-amber-400'
                : 'border-brand-border bg-brand-bg hover:border-brand-primary/50 hover:bg-[#F7FAF8]'
        "
        :disabled="submitting"
        @click="pickFile"
        @dragenter.prevent="dragOver = true"
        @dragover.prevent="dragOver = true"
        @dragleave.prevent="dragOver = false"
        @drop="onDrop"
      >
        <span
          class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-primary-dark text-white shadow-sm transition group-hover:scale-105"
        >
          <FileSpreadsheet class="h-7 w-7" :stroke-width="1.75" />
        </span>
        <template v-if="file">
          <p class="text-sm font-semibold text-brand-text">{{ file.name }}</p>
          <p class="text-xs text-brand-text-muted">{{ fileSizeLabel }}</p>
          <span
            class="inline-flex h-9 items-center gap-2 rounded-xl bg-brand-primary-dark px-4 text-xs font-semibold text-white"
          >
            <Upload class="h-3.5 w-3.5" />
            {{ t('pilgrims.import.replaceFile') }}
          </span>
        </template>
        <template v-else>
          <p class="text-sm font-semibold text-brand-text">{{ t('pilgrims.import.dropTitle') }}</p>
          <p class="max-w-sm text-xs text-brand-text-muted">{{ t('pilgrims.import.fileHint') }}</p>
          <span
            class="inline-flex h-10 items-center gap-2 rounded-xl bg-brand-primary-dark px-4 text-sm font-semibold text-white shadow-sm"
          >
            <Upload class="h-4 w-4" />
            {{ t('pilgrims.import.browseFile') }}
          </span>
        </template>
      </button>
      <div v-if="file" class="mt-2 flex justify-end">
        <button
          type="button"
          class="inline-flex h-8 items-center gap-1 rounded-lg px-2 text-xs font-semibold text-brand-text-secondary hover:bg-brand-bg hover:text-brand-text"
          :disabled="submitting"
          @click="clearFile"
        >
          <X class="h-3.5 w-3.5" />
          {{ t('pilgrims.import.clearFile') }}
        </button>
      </div>
    </div>

    <p
      v-if="localError"
      class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"
    >
      {{ localError }}
    </p>

    <!-- Import progress animation -->
    <section
      v-if="submitting"
      class="relative overflow-hidden rounded-2xl border border-brand-primary/20 bg-gradient-to-br from-[#F3F8F5] via-white to-[#EEF6F1] p-5"
      aria-live="polite"
    >
      <div
        class="pointer-events-none absolute inset-x-0 top-0 h-1 overflow-hidden bg-brand-primary/10"
      >
        <div class="pilgrim-import-progress-bar h-full w-1/3 rounded-full bg-brand-primary" />
      </div>
      <div class="flex items-start gap-3">
        <span
          class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-primary-dark text-white"
        >
          <Loader2 class="h-5 w-5 animate-spin" />
        </span>
        <div class="min-w-0 flex-1 space-y-3">
          <div>
            <p class="font-semibold text-brand-text">{{ t('pilgrims.import.progressTitle') }}</p>
            <p class="text-xs text-brand-text-muted">{{ t('pilgrims.import.progressHint') }}</p>
          </div>
          <ul class="space-y-2">
            <li
              v-for="(step, index) in importSteps"
              :key="step"
              class="flex items-center gap-2 text-sm"
              :class="index === 1 ? 'font-semibold text-brand-primary-dark' : 'text-brand-text-secondary'"
            >
              <span
                class="h-2 w-2 rounded-full"
                :class="
                  index === 1
                    ? 'animate-pulse bg-brand-primary'
                    : index === 0
                      ? 'bg-brand-primary/70'
                      : 'bg-brand-border'
                "
              />
              {{ step }}
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Completion celebration -->
    <section
      v-if="showCompletion && result && !submitting"
      class="pilgrim-import-complete relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-[#F3F8F5] p-5 shadow-sm"
      aria-live="polite"
    >
      <div class="flex items-start gap-3">
        <span
          class="pilgrim-import-check flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow"
        >
          <CheckCircle2 v-if="result.failed_count === 0" class="h-6 w-6" />
          <Sparkles v-else class="h-6 w-6" />
        </span>
        <div class="min-w-0 flex-1 space-y-2">
          <p class="text-base font-bold text-brand-text">
            {{
              result.failed_count === 0
                ? t('pilgrims.import.completeTitle')
                : t('pilgrims.import.partialTitle')
            }}
          </p>
          <p class="text-sm text-brand-text-secondary">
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
          <div class="flex flex-wrap gap-2 pt-1">
            <span
              class="inline-flex h-8 items-center rounded-full bg-emerald-100 px-3 text-xs font-semibold text-emerald-900"
            >
              {{ t('pilgrims.import.statImported', { n: result.imported_count }) }}
            </span>
            <span
              v-if="(result.skipped_count ?? 0) > 0"
              class="inline-flex h-8 items-center rounded-full bg-sky-100 px-3 text-xs font-semibold text-sky-950"
            >
              {{ t('pilgrims.import.statSkipped', { n: result.skipped_count }) }}
            </span>
            <span
              class="inline-flex h-8 items-center rounded-full bg-brand-bg px-3 text-xs font-semibold text-brand-text"
            >
              {{ t('pilgrims.import.statTotal', { n: result.total_rows }) }}
            </span>
            <span
              v-if="result.failed_count > 0"
              class="inline-flex h-8 items-center rounded-full bg-amber-100 px-3 text-xs font-semibold text-amber-950"
            >
              {{ t('pilgrims.import.statFailed', { n: result.failed_count }) }}
            </span>
          </div>
        </div>
        <button
          type="button"
          class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-text-muted hover:bg-white hover:text-brand-text"
          :aria-label="t('pilgrims.closeDrawer')"
          @click="dismissCompletion"
        >
          <X class="h-4 w-4" />
        </button>
      </div>

      <div
        v-if="result.failed_count > 0"
        class="mt-4 space-y-3 rounded-2xl border border-amber-200 bg-amber-50/70 p-4"
      >
        <div>
          <h3 class="text-sm font-bold text-amber-950">{{ t('pilgrims.import.repairTitle') }}</h3>
          <p class="mt-1 text-xs text-amber-900/90">{{ t('pilgrims.import.repairHint') }}</p>
        </div>
        <ol class="space-y-1 text-xs font-medium text-amber-950">
          <li>{{ t('pilgrims.import.repairStep1') }}</li>
          <li>{{ t('pilgrims.import.repairStep2') }}</li>
          <li>{{ t('pilgrims.import.repairStep3') }}</li>
        </ol>
        <div class="flex flex-col gap-2 sm:flex-row">
          <button
            type="button"
            class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-primary-dark px-4 text-sm font-semibold text-white"
            :disabled="!result.failed_rows_xlsx_base64"
            @click="emit('download-failed-rows')"
          >
            <Download class="h-4 w-4" />
            {{ t('pilgrims.import.downloadFailedRows') }}
          </button>
          <button
            type="button"
            class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-xl border border-amber-300 bg-white px-4 text-sm font-semibold text-amber-950"
            @click="prepareRetryUpload"
          >
            <Upload class="h-4 w-4" />
            {{ t('pilgrims.import.readyToRetry') }}
          </button>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-amber-200/80 pt-3">
          <h4 class="text-xs font-semibold text-amber-950">{{ t('pilgrims.import.failedTitle') }}</h4>
          <button
            type="button"
            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-amber-200 bg-white px-2.5 text-[11px] font-semibold text-amber-950"
            @click="emit('download-errors')"
          >
            {{ t('pilgrims.import.downloadErrors') }}
          </button>
        </div>
        <ul class="max-h-40 space-y-1 overflow-auto text-xs text-amber-950/90">
          <li v-for="error in result.errors" :key="`${error.row}-${error.code}`">
            {{ t('pilgrims.import.row', { n: error.row }) }} — {{ error.message }}
          </li>
        </ul>
      </div>
    </section>
  </AppFormDrawer>
</template>

<style scoped>
.pilgrim-import-progress-bar {
  animation: pilgrim-import-slide 1.4s ease-in-out infinite;
}

.pilgrim-import-complete {
  animation: pilgrim-import-fade-up 0.45s ease-out;
}

.pilgrim-import-check {
  animation: pilgrim-import-pop 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}

@keyframes pilgrim-import-slide {
  0% {
    transform: translateX(-120%);
  }
  100% {
    transform: translateX(320%);
  }
}

@keyframes pilgrim-import-fade-up {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pilgrim-import-pop {
  0% {
    transform: scale(0.6);
    opacity: 0.4;
  }
  70% {
    transform: scale(1.08);
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}
</style>
