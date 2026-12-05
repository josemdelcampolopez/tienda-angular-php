export class Reloj {
  id: number = -1;
  sku?: string;
  marca?: string;
  modelo?: string;
  categoria?: 'Automatico' | 'Cronografo' | 'Buceo' | 'Vestir' | 'Smartwatch' | 'Deportivo';
  tipo_movimiento?: 'Automatico' | 'Mecanico Manual' | 'Cuarzo' | 'Solar' | 'Smart';
  material_caja?: string;
  material_correa?: string;
  diametro_mm?: number;
  resistencia_agua_atm?: number;
  precio?: number;
  stock?: number;
  descripcion?: string;
  creado_en?: Date | string;
  actualizado_en?: Date | string;
}
