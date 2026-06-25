<?php

declare(strict_types=1);

namespace App\Services\HL7;

/**
 * Representa un segmento HL7.
 *
 * Ejemplo:
 *
 * PID|||12345||PEREZ^JUAN
 *
 */
class HL7Segment extends HL7Node
{
    /**
     * Nombre del segmento (PID, MSH, OBX...)
     */
    private string $name;

    /**
     * @var HL7Field[]
     */
    private array $fields = [];

    public function __construct(
        string $name,
        ?HL7Node $parent = null,
        int $position = 1
    ) {
        parent::__construct($parent, $position);

        $this->name = strtoupper($name);
    }

    /**
     * Nombre del segmento.
     */
    public function name(): string
    {
        return $this->name;
    }

    /**
     * Cambiar nombre del segmento.
     */
    public function setName(string $name): self
    {
        $this->name = strtoupper($name);

        return $this;
    }

    /**
     * Añade un campo al segmento.
     */
    public function addField(HL7Field $field): self
    {
        $field->setParent($this);
        $field->setPosition(count($this->fields) + 1);

        $this->fields[] = $field;

        return $this;
    }

    /**
     * Devuelve un campo por posición.
     */
    public function field(int $position): ?HL7Field
    {
        return $this->fields[$position - 1] ?? null;
    }

    /**
     * Crea el campo si no existe.
     */
    public function getOrCreateField(int $position): HL7Field
    {
        while (count($this->fields) < $position) {

            $this->addField(new HL7Field());

        }

        return $this->field($position);
    }

    /**
     * Elimina un campo.
     */
    public function removeField(int $position): self
    {
        if (!isset($this->fields[$position - 1])) {
            return $this;
        }

        unset($this->fields[$position - 1]);

        $this->fields = array_values($this->fields);

        foreach ($this->fields as $i => $field) {
            $field->setPosition($i + 1);
        }

        return $this;
    }

    /**
     * Todos los campos.
     *
     * @return HL7Field[]
     */
    public function fields(): array
    {
        return $this->fields;
    }

    /**
     * Número de campos.
     */
    public function count(): int
    {
        return count($this->fields);
    }

    /**
     * Documento al que pertenece.
     */
    public function document(): ?HL7Document
    {
        return $this->parent instanceof HL7Document
            ? $this->parent
            : null;
    }

    /**
     * Ruta.
     */
    public function path(): string
    {
        return $this->name;
    }

    /**
     * Reconstruye el segmento HL7.
     */
    public function value(): string
    {
        $parts = [$this->name];

        foreach ($this->fields as $field) {
            $parts[] = $field->value();
        }

        return implode('|', $parts);
    }

    /**
     * Alias.
     */
    public function toHL7(): string
    {
        return $this->value();
    }

    /**
     * No se usa.
     */
    public function setValue(string $value): self
    {
        return $this;
    }

    /**
     * ¿Existe un campo?
     */
    public function hasField(int $position): bool
    {
        return isset($this->fields[$position - 1]);
    }

    /**
     * Convierte a array.
     */
    public function toArray(): array
    {
        return [

            'type' => 'segment',

            'name' => $this->name,

            'position' => $this->position,

            'path' => $this->path(),

            'fields' => array_map(

                static fn(HL7Field $field) => $field->toArray(),

                $this->fields

            )

        ];
    }

    /**
     * JSON.
     */
    public function toJson(): string
    {
        return json_encode(
            $this->toArray(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Segmento vacío.
     */
    public function isEmpty(): bool
    {
        return empty($this->fields);
    }

    public function __toString(): string
    {
        return $this->toHL7();
    }
}