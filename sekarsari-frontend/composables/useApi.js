export const useApi = (path, options = {}) => {
  const config = useRuntimeConfig();

  // If path is a ref or computed, it needs to be processed inside useFetch's URL
  const url = computed(() => {
    const p = typeof path === 'function' ? path() : unref(path);
    return config.public.apiBase + p;
  });

  return useFetch(url, {
    key: options.key || (typeof path === 'function' ? undefined : unref(path)),
    ...options
  });
};
