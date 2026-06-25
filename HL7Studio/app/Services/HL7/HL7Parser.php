<?php

declare(strict_types=1);

namespace App\Services\HL7;

class HL7Parser
{
    public static function parse(string $hl7):HL7Document
    {
        $document=new HL7Document();

        $lines=preg_split("/\r\n|\n|\r/",$hl7);

        foreach($lines as $line){

            if(trim($line)===''){
                continue;
            }

            $parts=explode('|',$line);

            $segment=new HL7Segment(array_shift($parts));

            foreach($parts as $fieldText){

                $field=new HL7Field();

                $field->setValue($fieldText);

                $segment->addField($field);

            }

            $document->addSegment($segment);

        }

        return $document;
    }
}