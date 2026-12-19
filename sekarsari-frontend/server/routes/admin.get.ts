export default defineEventHandler((event) => {
  const config = useRuntimeConfig(event)
  const apiBase = new URL(config.public.apiBase)
  const backendPrefix = apiBase.pathname.replace(/\/api\/?$/, '').replace(/\/$/, '')
  const loginPath = `${backendPrefix}/admin/login` || '/admin/login'

  return sendRedirect(event, new URL(loginPath, apiBase.origin).toString(), 302)
})
