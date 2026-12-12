/** Padanan `Str::slug()` Laravel untuk teks Latin. Dipakai app dan server (sitemap). */
export function slugify(text: string | null | undefined): string {
  return (text ?? '')
    .normalize('NFKD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/@/g, '-at-')
    .toLowerCase()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/[\s-]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

/** Slug kanonik: slug dari API, atau turunan judul kalau kolom slug kosong. */
export function canonicalSlug(slug: string | null | undefined, title: string | null | undefined): string {
  return slug && slug.trim() !== '' ? slug : slugify(title) || 'detail'
}
