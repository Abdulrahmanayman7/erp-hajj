/** ISO alpha-2 → Arabic label (mirrors supervisor sheet nationality map). */
const ISO_TO_AR: Record<string, string> = {
  SA: 'المملكة العربية السعودية',
  EG: 'مصر',
  LK: 'سريلانكا',
  PK: 'باكستان',
  IN: 'الهند',
  JO: 'الأردن',
  ID: 'إندونيسيا',
  BD: 'بنغلاديش',
  YE: 'اليمن',
  SD: 'السودان',
  SY: 'سوريا',
  PS: 'فلسطين',
  LB: 'لبنان',
  IQ: 'العراق',
  MA: 'المغرب',
  TN: 'تونس',
  DZ: 'الجزائر',
  KW: 'الكويت',
  AE: 'الإمارات',
  QA: 'قطر',
  BH: 'البحرين',
  OM: 'عمان',
  TR: 'تركيا',
  NG: 'نيجيريا',
  TD: 'تشاد',
  ML: 'مالي',
  NE: 'النيجر',
}

export function nationalityLabelAr(code: string | null | undefined): string {
  if (!code) return '—'
  const key = code.trim().toUpperCase()
  if (!key) return '—'
  return ISO_TO_AR[key] ?? ISO_TO_AR[key.slice(0, 2)] ?? code
}
