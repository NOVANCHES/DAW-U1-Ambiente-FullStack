import { mount } from '@vue/test-utils'
import { describe, expect, it } from 'vitest'
import DataGrid from './DataGrid.vue'

describe('DataGrid', () => {
  const columns = [
    { key: 'nombre', label: 'Nombre' },
    { key: 'rol', label: 'Rol' }
  ]
  const rows = [
    { id: 1, nombre: 'Admin', rol: 'ADMIN_SISTEMA' },
    { id: 2, nombre: 'Juan', rol: 'CLIENTE' }
  ]

  it('renderiza registros correctamente', () => {
    const wrapper = mount(DataGrid, {
      props: { columns, rows }
    })
    expect(wrapper.text()).toContain('Admin')
    expect(wrapper.text()).toContain('Juan')
  })

  it('filtra registros por búsqueda de texto', async () => {
    const wrapper = mount(DataGrid, {
      props: { columns, rows }
    })
    const input = wrapper.get('input[type="search"]')
    await input.setValue('Juan')
    expect(wrapper.text()).toContain('Juan')
    expect(wrapper.text()).not.toContain('ADMIN_SISTEMA')
  })
})
