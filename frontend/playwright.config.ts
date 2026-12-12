import { defineConfig, devices } from '@playwright/test'

const PORT = 3210
const API_PORT = 8788
const API = `http://localhost:${API_PORT}/api/v1`

/** E2E terhadap build produksi (`pnpm build` dulu) dan mock API. */
export default defineConfig({
  testDir: 'tests/e2e',
  fullyParallel: true,
  reporter: process.env.CI ? 'github' : 'list',
  use: { baseURL: `http://localhost:${PORT}`, trace: 'retain-on-failure' },
  projects: [
    { name: 'desktop', use: { ...devices['Desktop Chrome'] } },
    { name: 'mobile', use: { ...devices['Pixel 7'] }, testMatch: /layout\.spec/ },
  ],
  webServer: [
    {
      command: 'node tests/mock-api/server.mjs',
      env: { MOCK_API_PORT: String(API_PORT) },
      url: `${API}/home`,
      reuseExistingServer: false,
    },
    {
      command: 'node .output/server/index.mjs',
      env: {
        PORT: String(PORT),
        NUXT_API_BASE: API,
        NUXT_PUBLIC_API_BASE: API,
        NUXT_SITE_URL: 'https://www.smkn1amuntai.sch.id',
        NUXT_PURGE_TOKEN: 'token-e2e',
      },
      url: `http://localhost:${PORT}/robots.txt`,
      reuseExistingServer: false,
    },
  ],
})
