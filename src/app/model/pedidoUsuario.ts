export class PedidoUsuario {
  id: number = -1
  // Datos de envío
  nombre_completo: string = ''
  direccion: string = ''
  localidad: string = ''
  codigo_postal: string = ''
  //Datos de pago
  tipo_tarjeta: string = ''
  numero_tarjeta: string = ''
  caducidad_tarjeta: string = ''
  cvv: string = ''
}
