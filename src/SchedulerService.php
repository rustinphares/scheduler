<?php
declare(strict_types=1);

namespace Acme\Scheduler;

use DateInterval;

final class SchedulerService
{
    public static function normalizeRanges(array $ranges): array
    {
        if (empty($ranges)) return [];

        usort($ranges, fn($a,$b) => $a->start <=> $b->start);

        $out = [];
        $current = $ranges[0];

        for ($i=1;$i<count($ranges);$i++){
            $next=$ranges[$i];
            if ($current->overlaps($next) || $current->contiguous($next)) {
                $current = $current->mergeWith($next);
            } else {
                $out[] = $current;
                $current = $next;
            }
        }
        $out[]=$current;
        return $out;
    }

    public static function intersectTwoRangeLists(array $a, array $b): array
    {
        $i=$j=0; $out=[];
        while($i<count($a)&&$j<count($b)){
            $ra=$a[$i]; $rb=$b[$j];
            $inter=$ra->intersection($rb);
            if($inter) $out[]=$inter;
            if($ra->end < $rb->end) $i++; else $j++;
        }
        return $out;
    }

    public static function findGroupAvailability(array $people, ?DateInterval $minDuration=null): array
    {
        if(empty($people)) return [];
        $result=$people[0]->normalize()->ranges;

        for($i=1;$i<count($people);$i++){
            $result=self::intersectTwoRangeLists($result,$people[$i]->normalize()->ranges);
            if(empty($result)) return [];
        }

        if($minDuration) $result=self::filterMinimumDuration($result,$minDuration);
        return $result;
    }

    public static function filterMinimumDuration(array $ranges, DateInterval $min): array
    {
        $seconds = ($min->d*86400)+($min->h*3600)+($min->i*60)+($min->s??0);
        return array_filter($ranges, fn($r)=>$r->durationSeconds()>=$seconds);
    }
}
