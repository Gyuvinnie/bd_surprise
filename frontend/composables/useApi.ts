// composables/useApi.ts
export const useApi = () => {
  const config = useRuntimeConfig()
  const base = config.public.apiBase

  const get = async <T>(path: string): Promise<T> => {
    try {
      return await $fetch<T>(`${base}${path}`)
    } catch (e) {
      console.error(`[API GET] ${path}`, e)
      throw e
    }
  }

  const post = async <T>(path: string, body: Record<string, unknown> | FormData): Promise<T> => {
    const isFormData = body instanceof FormData
    try {
      return await $fetch<T>(`${base}${path}`, {
        method: 'POST',
        body,
        headers: isFormData ? undefined : { 'Content-Type': 'application/json' },
      })
    } catch (e) {
      console.error(`[API POST] ${path}`, e)
      throw e
    }
  }

  const del = async <T>(path: string): Promise<T> => {
    try {
      console.log(`[API DELETE] calling ${base}${path}`)
      const result = await $fetch<T>(`${base}${path}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' },
      })
      console.log(`[API DELETE] success`, result)
      return result
    } catch (e) {
      console.error(`[API DELETE] ${path} failed:`, e)
      throw e
    }
  }

  return { get, post, del }
}