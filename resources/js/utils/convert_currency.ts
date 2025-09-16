export const formatBRL = (value: number) => {
    if (value == undefined)
        value = 0
  return value.toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })
}