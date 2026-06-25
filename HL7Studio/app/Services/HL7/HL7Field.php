<?php

declare(strict_types=1);

namespace App\Services\HL7;

class HL7Field extends HL7Node
{
    /**
     * @var HL7Repetition[]
     */
    private array $repetitions = [];

    public function addRepetition(HL7Repetition $repetition): self
    {
        $repetition->setParent($this);
        $repetition->setPosition(count($this->repetitions) + 1);

        $this->repetitions[] = $repetition;

        return $this;
    }

    public function repetition(int $position = 1): ?HL7Repetition
    {
        return $this->repetitions[$position - 1] ?? null;
    }

    public function component(int $position): ?HL7Component
    {
        return $this->repetition()?->component($position);
    }

    /**
     * @return HL7Repetition[]
     */
    public function repetitions(): array
    {
        return $this->repetitions;
    }

    public function hasRepetitions(): bool
    {
        return count($this->repetitions) > 1;
    }

    public function value(): string
    {
        return implode(
            '~',
            array_map(
                fn(HL7Repetition $rep) => $rep->value(),
                $this->repetitions
            )
        );
    }

    public function setValue(string $value): self
    {
        $this->repetitions = [];

        foreach (explode('~', $value) as $rep) {

            $repetition = new HL7Repetition();

            $repetition->setValue($rep);

            $this->addRepetition($repetition);
        }

        return $this;
    }

    public function segment(): ?HL7Segment
    {
        return $this->parent instanceof HL7Segment
            ? $this->parent
            : null;
    }

    public function path(): string
    {
        return $this->segment()->name().".".$this->position;
    }

    public function toArray(): array
    {
        return [

            'type'=>'field',

            'position'=>$this->position,

            'path'=>$this->path(),

            'value'=>$this->value(),

            'repetitions'=>array_map(

                fn(HL7Repetition $rep)=>$rep->toArray(),

                $this->repetitions

            )

        ];
    }
}