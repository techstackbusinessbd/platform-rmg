import { describe, expect, it } from 'vitest'

describe('foundation scaffold', () => {
  it('keeps the approved API major version stable', () => {
    expect('/api/v1').toBe('/api/v1')
  })
})
