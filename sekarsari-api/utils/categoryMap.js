export function apiTokenFromFrontendSlug(frontendSlug) {
  const s = frontendSlug.toLowerCase();

  if (s.includes('bunga-papan') || s === 'papan') return 'papan';
  if (s.includes('bucket')) return 'bucket';

  // bunga-mobil -> bunga mobil
  return s.replace(/-/g, ' ');
}
