export const useApi = (path, options = {}) => {
  // Hoist useApiBase() outside computed to ensure Nuxt context is available (SSR-safe)
  const apiBase = useApiBase();

  const url = computed(() => {
    const p = typeof path === 'function' ? path() : unref(path);
    return apiBase + p;
  });

  return useFetch(url, {
    ...options
  });
};
