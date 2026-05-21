export const useImageUrl = (imagePath) => {
  if (!imagePath) {
    return '/placeholder.jpg'; // pastikan ada gambar placeholder.jpg di public/
  }

  // Jika imagePath sudah URL penuh
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
    return useNormalizeAssetUrl(imagePath);
  }

  // Gabungkan baseUrl storage
  const rawUrl = `${useApiBase().replace('/api', '')}/storage/${imagePath}`;
  return useNormalizeAssetUrl(rawUrl);
};
