import 'dart:async';
import 'package:flutter/material.dart';
import 'package:intl/intl.dart';

/// Widget untuk menampilkan jam real-time yang update setiap detik
class RealTimeClock extends StatefulWidget {
  final TextStyle? style;
  final String format;
  final bool showSeconds;

  const RealTimeClock({
    super.key,
    this.style,
    this.format = 'HH:mm:ss',
    this.showSeconds = true,
  });

  @override
  State<RealTimeClock> createState() => _RealTimeClockState();
}

class _RealTimeClockState extends State<RealTimeClock> {
  late Timer _timer;
  late String _timeString;

  @override
  void initState() {
    super.initState();
    _updateTime();
    // Update setiap detik
    _timer = Timer.periodic(const Duration(seconds: 1), (Timer t) {
      _updateTime();
    });
  }

  void _updateTime() {
    final now = DateTime.now();
    setState(() {
      _timeString = DateFormat(widget.format).format(now);
    });
  }

  @override
  void dispose() {
    _timer.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Text(
      _timeString,
      style: widget.style,
    );
  }
}

/// Widget untuk menampilkan tanggal dan jam real-time
class RealTimeDateTime extends StatefulWidget {
  final TextStyle? dateStyle;
  final TextStyle? timeStyle;
  final bool showDate;
  final bool showTime;
  final bool showSeconds;
  final MainAxisAlignment alignment;
  final CrossAxisAlignment crossAlignment;

  const RealTimeDateTime({
    super.key,
    this.dateStyle,
    this.timeStyle,
    this.showDate = true,
    this.showTime = true,
    this.showSeconds = true,
    this.alignment = MainAxisAlignment.start,
    this.crossAlignment = CrossAxisAlignment.start,
  });

  @override
  State<RealTimeDateTime> createState() => _RealTimeDateTimeState();
}

class _RealTimeDateTimeState extends State<RealTimeDateTime> {
  late Timer _timer;
  late String _dateString;
  late String _timeString;

  @override
  void initState() {
    super.initState();
    _updateDateTime();
    // Update setiap detik
    _timer = Timer.periodic(const Duration(seconds: 1), (Timer t) {
      _updateDateTime();
    });
  }

  void _updateDateTime() {
    final now = DateTime.now();
    setState(() {
      _dateString = DateFormat('EEEE, dd MMMM yyyy', 'id_ID').format(now);
      _timeString = DateFormat(
        widget.showSeconds ? 'HH:mm:ss' : 'HH:mm',
      ).format(now);
    });
  }

  @override
  void dispose() {
    _timer.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      mainAxisAlignment: widget.alignment,
      crossAxisAlignment: widget.crossAlignment,
      children: [
        if (widget.showDate)
          Text(
            _dateString,
            style: widget.dateStyle ??
                const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w500,
                ),
          ),
        if (widget.showDate && widget.showTime) const SizedBox(height: 4),
        if (widget.showTime)
          Text(
            _timeString,
            style: widget.timeStyle ??
                const TextStyle(
                  fontSize: 24,
                  fontWeight: FontWeight.bold,
                ),
          ),
      ],
    );
  }
}

/// Widget untuk menampilkan waktu relatif yang update setiap menit
/// Contoh: "Baru saja", "5 menit yang lalu", "2 jam yang lalu"
class RelativeTimeWidget extends StatefulWidget {
  final DateTime dateTime;
  final TextStyle? style;

  const RelativeTimeWidget({
    super.key,
    required this.dateTime,
    this.style,
  });

  @override
  State<RelativeTimeWidget> createState() => _RelativeTimeWidgetState();
}

class _RelativeTimeWidgetState extends State<RelativeTimeWidget> {
  late Timer _timer;
  late String _relativeTime;

  @override
  void initState() {
    super.initState();
    _updateRelativeTime();
    // Update setiap 1 menit untuk efisiensi
    _timer = Timer.periodic(const Duration(minutes: 1), (Timer t) {
      _updateRelativeTime();
    });
  }

  void _updateRelativeTime() {
    setState(() {
      _relativeTime = _getRelativeTime(widget.dateTime);
    });
  }

  String _getRelativeTime(DateTime date) {
    final now = DateTime.now();
    final difference = now.difference(date);

    if (difference.inDays == 0) {
      if (difference.inHours == 0) {
        if (difference.inMinutes == 0) {
          return 'Baru saja';
        }
        return '${difference.inMinutes} menit yang lalu';
      }
      return '${difference.inHours} jam yang lalu';
    } else if (difference.inDays == 1) {
      return 'Kemarin';
    } else if (difference.inDays < 7) {
      return '${difference.inDays} hari yang lalu';
    } else {
      return DateFormat('dd MMM yyyy').format(date);
    }
  }

  @override
  void dispose() {
    _timer.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Text(
      _relativeTime,
      style: widget.style,
    );
  }
}
