<?php

declare(strict_types=1);

namespace App\Services\HL7;

class HL7Document
{
    /**
     * @var HL7Segment[]
     */
    private array $segments=[];

    public function addSegment(HL7Segment $segment):self
    {
        $segment->setParent($this);

        $segment->setPosition(count($this->segments)+1);

        $this->segments[]=$segment;

        return $this;
    }

    public function segment(string $name,int $occurrence=1):?HL7Segment
    {
        $count=0;

        foreach($this->segments as $segment){

            if($segment->name()===$name){

                $count++;

                if($count===$occurrence){

                    return $segment;

                }

            }

        }

        return null;
    }

    /**
     * @return HL7Segment[]
     */
    public function segments():array
    {
        return $this->segments;
    }

    public function toHL7():string
    {
        return implode(

            "\r",

            array_map(

                fn(HL7Segment $segment)=>$segment->value(),

                $this->segments

            )

        );
    }

    public function toArray():array
    {
        return array_map(

            fn(HL7Segment $segment)=>$segment->toArray(),

            $this->segments

        );
    }
}