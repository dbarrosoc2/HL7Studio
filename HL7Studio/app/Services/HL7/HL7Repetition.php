<?php

declare(strict_types=1);

namespace App\Services\HL7;

class HL7Repetition extends HL7Node
{
    /**
     * @var HL7Component[]
     */
    private array $components = [];

    public function addComponent(HL7Component $component): self
    {
        $component->setParent($this);
        $component->setPosition(count($this->components) + 1);

        $this->components[] = $component;

        return $this;
    }

    public function component(int $position): ?HL7Component
    {
        return $this->components[$position - 1] ?? null;
    }

    /**
     * @return HL7Component[]
     */
    public function components(): array
    {
        return $this->components;
    }

    public function value(): string
    {
        return implode(
            '^',
            array_map(
                fn(HL7Component $component) => $component->value(),
                $this->components
            )
        );
    }

    public function setValue(string $value): self
    {
        $this->components = [];

        $parts = explode('^', $value);

        foreach ($parts as $part) {
            $this->addComponent(new HL7Component($part));
        }

        return $this;
    }

    public function field(): ?HL7Field
    {
        return $this->parent instanceof HL7Field
            ? $this->parent
            : null;
    }

    public function path(): string
    {
        if (!$this->parent instanceof HL7Field) {
            return '';
        }

        return $this->parent->path();
    }

    public function toArray(): array
    {
        return [
            'type' => 'repetition',
            'position' => $this->position,
            'path' => $this->path(),
            'components' => array_map(
                fn(HL7Component $component) => $component->toArray(),
                $this->components
            )
        ];
    }
}