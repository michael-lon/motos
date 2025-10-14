<div>
  <div class="text-2xl mb-6">Lista de Motos</div>
  <div class="flex gap-3">
    <flux:input wire:model.live="search" icon="magnifying-glass" placeholder="Search orders" />
    <flux:modal.trigger name="edit-profile">
      <flux:button wire:click="create()" variant="primary" icon="plus" class="cursor-pointer">
        Agregar
      </flux:button>
    </flux:modal.trigger>x
  </div>
  <div class="flex items-center justify-center">
    <table class="border-separate w-full border-spacing-y-2 text-sm">
      <thead class="bg-gray-500 text-bg-gray-100">
        <tr>
          <th class="th-class">ID</th>
          <th class="th-class">Marca</th>
          <th class="th-class">Modelo</th>
          <th class="th-class">Color</th>
          <th class="th-class">Estado</th>
          <th class="th-class">Precio</th>
          <th class="th-class">Opciones</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="td-class">1</td>
          <td class="td-class">Honda</td>
          <td class="td-class">CB-190</td>
          <td class="td-class">Azul</td>
          <td class="td-class">Nuevo</td>
          <td class="td-class">S/ 5 500</td>
          <td class="td-class">

            <flux:button wire:click="edit()" icon="pencil-square" size="xs" class="cursor-pointer"></flux:button>
            <flux:button wire:click="delete()" variant="danger" icon="trash" size="xs" class="cursor-pointer"></flux:button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <div></div>
</div>
