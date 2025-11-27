export const useApi = (path) => {
  const config = useRuntimeConfig();

  return useFetch(config.public.apiBase + path, {
    server: false,   // ⬅ penting: hanya fetch di client
    lazy: false,
    immediate: true,
  });
};
