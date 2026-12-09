import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/dio_client.dart';
import '../../auth/providers/auth_provider.dart';
import '../providers/school_data_providers.dart';

class AttendanceScreen extends ConsumerWidget {
  const AttendanceScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final attAsync = ref.watch(attendanceProvider);

    return Scaffold(
      appBar: AppBar(title: Text(user.isTeacher ? 'Mark Class Attendance' : 'Child Attendance')),
      body: attAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) {
          if (items.isEmpty) return const Center(child: Text('No attendance records yet.'));
          return ListView.separated(
            padding: const EdgeInsets.all(16),
            itemCount: items.length,
            separatorBuilder: (_, _) => const SizedBox(height: 8),
            itemBuilder: (context, i) {
              final item = items[i] as Map<String, dynamic>;
              if (user.isTeacher) {
                final student = item['student'] as Map<String, dynamic>;
                final att = item['attendance'] as Map<String, dynamic>?;
                return Card(
                  child: ListTile(
                    title: Text(student['name']?.toString() ?? ''),
                    subtitle: Text('Status: ${att?['status'] ?? 'Not marked'}'),
                    trailing: Wrap(
                      spacing: 6,
                      children: [
                        FilledButton.tonal(
                          onPressed: () async {
                            await ref.read(dioProvider).post('/verified/attendance', data: {
                              'student_id': student['id'],
                              'status': 'present',
                            });
                            ref.invalidate(attendanceProvider);
                          },
                          child: const Text('P'),
                        ),
                        OutlinedButton(
                          onPressed: () async {
                            await ref.read(dioProvider).post('/verified/attendance', data: {
                              'student_id': student['id'],
                              'status': 'absent',
                            });
                            ref.invalidate(attendanceProvider);
                          },
                          child: const Text('A'),
                        ),
                      ],
                    ),
                  ),
                );
              }
              return Card(
                child: ListTile(
                  leading: Icon(
                    item['status'] == 'present' ? Icons.check_circle : Icons.cancel,
                    color: item['status'] == 'present' ? Colors.green : Colors.red,
                  ),
                  title: Text('Date: ${item['attendance_date']}'),
                  subtitle: Text('Source: ${item['source']} • In: ${item['check_in_at'] ?? '-'}'),
                  trailing: Chip(label: Text((item['status'] as String).toUpperCase())),
                ),
              );
            },
          );
        },
      ),
    );
  }
}

class HomeworkScreen extends ConsumerWidget {
  const HomeworkScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final hwAsync = ref.watch(homeworkProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Homework')),
      floatingActionButton: user.isTeacher
          ? FloatingActionButton.extended(
              onPressed: () => _showAddHomeworkDialog(context, ref),
              icon: const Icon(Icons.add),
              label: const Text('Post Homework'),
            )
          : null,
      body: hwAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) => ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: items.length,
          itemBuilder: (context, i) {
            final hw = items[i] as Map<String, dynamic>;
            return Card(
              child: ListTile(
                title: Text(hw['title']?.toString() ?? ''),
                subtitle: Text('${hw['description']}\nDue: ${hw['due_date']}'),
                isThreeLine: true,
              ),
            );
          },
        ),
      ),
    );
  }

  Future<void> _showAddHomeworkDialog(BuildContext context, WidgetRef ref) async {
    final titleCtrl = TextEditingController();
    final descCtrl = TextEditingController();
    await showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Post Homework'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: titleCtrl, decoration: const InputDecoration(labelText: 'Title')),
            TextField(controller: descCtrl, decoration: const InputDecoration(labelText: 'Description')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          FilledButton(
            onPressed: () async {
              await ref.read(dioProvider).post('/verified/homework', data: {
                'grade_id': 1,
                'section_id': 1,
                'subject_id': 1,
                'title': titleCtrl.text,
                'description': descCtrl.text,
                'due_date': DateTime.now().add(const Duration(days: 2)).toIso8601String().split('T').first,
              });
              if (ctx.mounted) Navigator.pop(ctx);
              ref.invalidate(homeworkProvider);
            },
            child: const Text('Publish'),
          ),
        ],
      ),
    );
  }
}

class TimetableScreen extends ConsumerWidget {
  const TimetableScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final ttAsync = ref.watch(timetableProvider);
    return Scaffold(
      appBar: AppBar(title: const Text('Timetable')),
      body: ttAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) => ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: items.length,
          itemBuilder: (context, i) {
            final tt = items[i] as Map<String, dynamic>;
            final subject = tt['subject'] as Map<String, dynamic>?;
            return Card(
              child: ListTile(
                title: Text('${subject?['name'] ?? 'Subject'} (${tt['day_of_week']})'),
                subtitle: Text('${tt['start_time']} - ${tt['end_time']} • Room: ${tt['room_no'] ?? '-'}'),
              ),
            );
          },
        ),
      ),
    );
  }
}

class LeavesScreen extends ConsumerWidget {
  const LeavesScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final leavesAsync = ref.watch(leavesProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Leave Applications')),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _applyLeaveDialog(context, ref),
        icon: const Icon(Icons.edit_calendar),
        label: const Text('Apply Leave'),
      ),
      body: leavesAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) => ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: items.length,
          itemBuilder: (context, i) {
            final l = items[i] as Map<String, dynamic>;
            return Card(
              child: ListTile(
                title: Text('${l['from_date']} to ${l['to_date']}'),
                subtitle: Text('${l['reason']}\nStatus: ${l['status']}'),
                isThreeLine: true,
                trailing: (user.isTeacher && l['status'] == 'pending')
                    ? Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.check, color: Colors.green),
                            onPressed: () async {
                              await ref.read(dioProvider).post('/verified/leaves/${l['id']}/review', data: {'status': 'approved'});
                              ref.invalidate(leavesProvider);
                            },
                          ),
                          IconButton(
                            icon: const Icon(Icons.close, color: Colors.red),
                            onPressed: () async {
                              await ref.read(dioProvider).post('/verified/leaves/${l['id']}/review', data: {'status': 'rejected'});
                              ref.invalidate(leavesProvider);
                            },
                          ),
                        ],
                      )
                    : null,
              ),
            );
          },
        ),
      ),
    );
  }

  Future<void> _applyLeaveDialog(BuildContext context, WidgetRef ref) async {
    final reasonCtrl = TextEditingController();
    await showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Apply for Leave'),
        content: TextField(controller: reasonCtrl, decoration: const InputDecoration(labelText: 'Reason')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          FilledButton(
            onPressed: () async {
              final today = DateTime.now().toIso8601String().split('T').first;
              await ref.read(dioProvider).post('/verified/leaves', data: {
                'from_date': today,
                'to_date': today,
                'reason': reasonCtrl.text,
              });
              if (ctx.mounted) Navigator.pop(ctx);
              ref.invalidate(leavesProvider);
            },
            child: const Text('Submit'),
          ),
        ],
      ),
    );
  }
}

class FeesScreen extends ConsumerWidget {
  const FeesScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final feesAsync = ref.watch(feesProvider);
    return Scaffold(
      appBar: AppBar(title: const Text('Fees & Payments')),
      body: feesAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) => ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: items.length,
          itemBuilder: (context, i) {
            final f = items[i] as Map<String, dynamic>;
            final struct = f['fee_structure'] as Map<String, dynamic>?;
            return Card(
              child: ListTile(
                title: Text(struct?['title']?.toString() ?? 'Tuition Fee'),
                subtitle: Text('Due: \$${f['amount_due']} • Paid: \$${f['amount_paid']}'),
                trailing: Chip(label: Text((f['status'] as String).toUpperCase())),
              ),
            );
          },
        ),
      ),
    );
  }
}

class PtmScreen extends ConsumerWidget {
  const PtmScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final ptmAsync = ref.watch(ptmProvider);
    return Scaffold(
      appBar: AppBar(title: const Text('PTM Slots')),
      body: ptmAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
        data: (items) => ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: items.length,
          itemBuilder: (context, i) {
            final slot = items[i] as Map<String, dynamic>;
            final booked = slot['is_booked'] == true || slot['is_booked'] == 1;
            return Card(
              child: ListTile(
                title: Text('${slot['meeting_date']} (${slot['start_time']} - ${slot['end_time']})'),
                subtitle: Text('Location: ${slot['location'] ?? 'Campus'}'),
                trailing: booked
                    ? const Chip(label: Text('BOOKED'))
                    : (user.isParent
                        ? FilledButton(
                            onPressed: () async {
                              await ref.read(dioProvider).post('/verified/ptm/${slot['id']}/book');
                              ref.invalidate(ptmProvider);
                            },
                            child: const Text('Book'),
                          )
                        : const Chip(label: Text('AVAILABLE'))),
              ),
            );
          },
        ),
      ),
    );
  }
}

class ExamsAndReportsScreen extends ConsumerWidget {
  const ExamsAndReportsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final examsAsync = ref.watch(examsProvider);
    final reportsAsync = ref.watch(reportsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Exams & Progress Reports')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          const Text('Exam Schedules', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          examsAsync.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Text('Error: $e'),
            data: (exams) => Column(
              children: exams.map((e) => Card(
                child: ListTile(
                  title: Text(e['name']?.toString() ?? ''),
                  subtitle: Text('${e['start_date']} to ${e['end_date']}'),
                ),
              )).toList(),
            ),
          ),
          const SizedBox(height: 16),
          const Text('Progress Reports', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          reportsAsync.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Text('Error: $e'),
            data: (reports) => Column(
              children: reports.map((r) => Card(
                child: ListTile(
                  title: Text('${r['subject']?['name'] ?? 'Subject'} (${r['grade_letter'] ?? ''})'),
                  subtitle: Text('Marks: ${r['marks_obtained']} / ${r['max_marks']} • ${r['remarks'] ?? ''}'),
                ),
              )).toList(),
            ),
          ),
        ],
      ),
    );
  }
}

class CircularsAndSchedulesScreen extends ConsumerWidget {
  const CircularsAndSchedulesScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final circulars = ref.watch(newslettersProvider);
    final events = ref.watch(eventsProvider);
    final holidays = ref.watch(holidaysProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Circulars, Events & Holidays')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          const Text('Newsletters & Circulars', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          circulars.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Text('$e'),
            data: (items) => Column(
              children: items.map((c) => Card(
                child: ListTile(title: Text(c['title'] ?? ''), subtitle: Text(c['content'] ?? '')),
              )).toList(),
            ),
          ),
          const SizedBox(height: 12),
          const Text('Upcoming Events', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          events.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Text('$e'),
            data: (items) => Column(
              children: items.map((ev) => Card(
                child: ListTile(title: Text(ev['title'] ?? ''), subtitle: Text('${ev['event_date']} • ${ev['location'] ?? ''}')),
              )).toList(),
            ),
          ),
          const SizedBox(height: 12),
          const Text('Holidays', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          holidays.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Text('$e'),
            data: (items) => Column(
              children: items.map((h) => Card(
                child: ListTile(title: Text(h['title'] ?? ''), subtitle: Text('${h['start_date']} to ${h['end_date']}')),
              )).toList(),
            ),
          ),
        ],
      ),
    );
  }
}
