export const useApi = (path, options = {}) => {
  // Hoist useApiBase() outside computed to ensure Nuxt context is available (SSR-safe)
  const apiBase = useApiBase();

  const url = computed(() => {
    const p = typeof path === 'function' ? path() : unref(path);
    return apiBase + p;
  });

  // Generate a stable key based purely on the path itself (e.g. '/home')
  // This avoids host mismatches (localhost vs 192.168.x.x) during client hydration
  const pathVal = typeof path === 'function' ? path() : unref(path);
  const stableKey = options.key || `api-route:${pathVal}`;

  return useFetch(url, {
    key: stableKey,
    ...options
  });
};
