export const useImageUrl = (imagePath) => {
  const config = useRuntimeConfig();

  if (!imagePath) {
    return '/placeholder.jpg'; // pastikan ada gambar placeholder.jpg di public/
  }

  // Jika imagePath sudah URL penuh
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
    return imagePath;
  }

  // Gabungkan baseUrl storage
  return `${config.public.apiBase.replace('/api', '')}/storage/${imagePath}`;
};
