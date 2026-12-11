import { describe, expect, it } from 'vitest'
import { accountPathFor, backendOrigin, errorMessage, homeFor, isVerificationUrl, safeRedirect } from '~/utils/auth'

describe('safeRedirect', () => {
  it('accepts relative paths', () => {
    expect(safeRedirect('/siswa/dashboard')).toBe('/siswa/dashboard')
    expect(safeRedirect('/e-learning/3?page=2')).toBe('/e-learning/3?page=2')
    expect(safeRedirect(['/download'])).toBe('/download')
  })
  it.each(['//evil.test', '/\\evil.test', 'https://evil.test', 'javascript:alert(1)', 'siswa', '', '/\t/evil.test', '/login', '/login?redirect=/x', null, 5])(
    'rejects %s', (value) => {
      expect(safeRedirect(value)).toBeNull()
    })
})

describe('homeFor', () => {
  const backend = 'https://api.smkn1amuntai.sch.id/'
  it.each([
    [['siswa'], '/siswa/dashboard'],
    [['tas'], '/TAS/akun-saya'],
    [['guru', 'wali_kelas'], 'https://api.smkn1amuntai.sch.id/guru'],
    [['admin', 'guru'], 'https://api.smkn1amuntai.sch.id/admin'],
    [['osis'], 'https://api.smkn1amuntai.sch.id/admin'],
    [[], '/'],
  ] as const)('%j → %s', (roles, expected) => {
    expect(homeFor({ roles: [...roles] }, backend)).toBe(expected)
  })
  it('gives the account page per role', () => {
    expect(accountPathFor({ roles: ['siswa'] })).toBe('/siswa/akun-saya')
    expect(accountPathFor({ roles: ['guru'] })).toBeNull()
  })
})

describe('backendOrigin', () => {
  it('prefers the explicit backend url', () => {
    expect(backendOrigin('https://api.x.test/', 'https://other.test/api/v1')).toBe('https://api.x.test')
    expect(backendOrigin('', 'http://localhost:8000/api/v1')).toBe('http://localhost:8000')
  })
})

describe('isVerificationUrl', () => {
  const api = 'https://api.smkn1amuntai.sch.id/api/v1'
  it('only allows the backend verify endpoint', () => {
    expect(isVerificationUrl(`${api}/auth/email/verify/5/abc?expires=1&signature=x`, api)).toBe(true)
    expect(isVerificationUrl('https://evil.test/api/v1/auth/email/verify/5/abc', api)).toBe(false)
    expect(isVerificationUrl(`${api}/me/profile`, api)).toBe(false)
    expect(isVerificationUrl('bukan url', api)).toBe(false)
  })
})

describe('errorMessage', () => {
  it('uses the first validation error, then the message', () => {
    expect(errorMessage({ statusCode: 422, data: { message: 'x', errors: { email: ['Email salah.'] } } })).toBe('Email salah.')
    expect(errorMessage({ statusCode: 403, data: { message: 'Dilarang.' } })).toBe('Dilarang.')
    expect(errorMessage({ statusCode: 429 })).toContain('Terlalu banyak')
    expect(errorMessage({ statusCode: 500, data: { message: 'Server Error' } }, 'Gagal.')).toBe('Gagal.')
  })
})
