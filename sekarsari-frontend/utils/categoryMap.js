// Mapping slug frontend → token pencarian kategori API
export function apiTokenFromFrontendSlug(frontendSlug) {
  if (!frontendSlug) return ''

  const s = frontendSlug.toLowerCase()

  // Bunga Papan → special rule
  if (s.includes('papan')) return 'papan'

  // Bucket Bunga
  if (s.includes('bucket')) return 'bucket'

  // Default → bunga-mobil -> bunga mobil
  return s.replace(/-/g, ' ')
}
