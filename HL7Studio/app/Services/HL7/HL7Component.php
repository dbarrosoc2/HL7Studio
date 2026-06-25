<?php

declare(strict_types=1);

namespace App\Services\HL7;

/**
 * Clase base de todos los elementos del documento HL7.
 *
 * HL7Document
 *  └── HL7Segment
 *       └── HL7Field
 *            └── HL7Repetition
 *                 └── HL7Component
 *                      └── HL7SubComponent
 */
abstract class HL7Node
{
    protected ?HL7Node $parent = null;

    protected int $position = 0;

    public function __construct(?HL7Node $parent = null, int $position = 0)
    {
        $this->parent = $parent;
        $this->position = $position;
    }

    public function parent(): ?HL7Node
    {
        return $this->parent;
    }

    public function setParent(?HL7Node $parent): self
    {
        $this->parent = $parent;

        return $this;
    }

    public function position(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): self
    {
        $this->position = $position;

        return $this;
    }

    /**
     * Devuelve la ruta HL7.
     * Ejemplo:
     * PID.3.5
     */
    abstract public function path(): string;

    /**
     * Devuelve el valor textual.
     */
    abstract public function value(): string;

    /**
     * Modifica el valor.
     */
    abstract public function setValue(string $value): self;

    /**
     * Convierte el nodo en array.
     */
    abstract public function toArray(): array;
}