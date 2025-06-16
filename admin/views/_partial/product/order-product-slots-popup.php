   <?php
    $slots = "";
    if (!empty($bookedSlots['booked_slots'])) {
        $groupedSlots = [];

        foreach ($bookedSlots['booked_slots'] as $slot) {
            $date = $slot['opbs_date'];
            $timeRange = date('H:i', strtotime($slot['opbs_time_from'])) . ' - ' . date('H:i', strtotime($slot['opbs_time_to']));
            $groupedSlots[$date][] = $timeRange;
        }

        $slots = '';
        foreach ($groupedSlots as $date => $timeRanges) {
            $slots .= '<div class="booked-slotes-popover-item">';
            $slots .= '<span class="key">' . date('d M Y', strtotime($date)) . '</span>';
            $slots .= '<span class="value">';
            foreach ($timeRanges as $val) {
                $slots .= '<span class="time"> (' . $val . ')</span>';
            }
            $slots .= '</span>';
            $slots .= '</div>';
        }

        echo '<span class="link link-underline link-brand" tabindex="0" role="button" data-bs-toggle="popover" data-bs-trigger="focus"
        data-bs-placement="left" data-popover-html="#quantity-' . $order['op_qty'] . '"> ' . Labels::getLabel('LBL_BOOKED_SLOTS', $siteLangId) . '
        </span>
        <div class="hidden" id="quantity-' . $order['op_qty'] . '">
            <div class="booked-slotes">
                <div class="booked-slotes-head">
                    <h6 class="h6">' . Labels::getLabel('LBL_SLOTS:') . '</h6>
                </div>
                <div class="booked-slotes-body">
                    <div class="booked-slotes-popover">
                        ' . $slots . '
                    </div>
                </div>
            </div>
        </div>';
    }
    ?>