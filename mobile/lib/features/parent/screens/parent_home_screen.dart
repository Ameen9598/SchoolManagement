import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../auth/providers/auth_provider.dart';
import '../../shared/screens/module_screens.dart';
import 'bus_tracking_screen.dart';

class ParentHomeScreen extends ConsumerWidget {
  const ParentHomeScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final m = user.apiModules;
    final child = user.children.isNotEmpty ? user.children.first as Map<String, dynamic> : null;
    final gradeName = (child?['grade'] as Map<String, dynamic>?)?['name']?.toString() ?? '-';
    final sectionName = (child?['section'] as Map<String, dynamic>?)?['name']?.toString() ?? '-';

    final modules = <({String title, IconData icon, Color color, Widget page, bool enabled})>[
      (title: 'Attendance', icon: Icons.fact_check, color: Colors.teal, page: const AttendanceScreen(), enabled: m.attendance),
      (title: 'Live Bus GPS', icon: Icons.directions_bus, color: Colors.indigo, page: const BusTrackingScreen(), enabled: m.liveTracking),
      (title: 'Homework', icon: Icons.menu_book, color: Colors.orange, page: const HomeworkScreen(), enabled: m.homework),
      (title: 'Timetable', icon: Icons.schedule, color: Colors.blue, page: const TimetableScreen(), enabled: m.timetable),
      (title: 'Exams & Reports', icon: Icons.assessment, color: Colors.purple, page: const ExamsAndReportsScreen(), enabled: m.exam || m.report),
      (title: 'Fees', icon: Icons.payments, color: Colors.green, page: const FeesScreen(), enabled: m.fees),
      (title: 'PTM Booking', icon: Icons.groups, color: Colors.deepPurple, page: const PtmScreen(), enabled: m.ptm),
      (title: 'Leave Requests', icon: Icons.event_busy, color: Colors.redAccent, page: const LeavesScreen(), enabled: m.leave),
      (title: 'Circulars & Events', icon: Icons.campaign, color: Colors.amber.shade800, page: const CircularsAndSchedulesScreen(), enabled: m.newsletter || m.event || m.holiday),
    ].where((item) => item.enabled).toList();

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(user.schoolName, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
            Text('Parent: ${user.name}', style: const TextStyle(fontSize: 12, color: Colors.black54)),
          ],
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () => ref.read(authProvider.notifier).logout(),
          ),
        ],
      ),
      body: CustomScrollView(
        slivers: [
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [Color(0xFF4F46E5), Color(0xFF3730A3)],
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  borderRadius: BorderRadius.circular(18),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        const CircleAvatar(
                          radius: 26,
                          backgroundColor: Colors.white24,
                          child: Icon(Icons.person, color: Colors.white, size: 30),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                child?['name']?.toString() ?? 'Student',
                                style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                              ),
                              Text(
                                'Class: $gradeName - Section $sectionName',
                                style: const TextStyle(color: Colors.white70, fontSize: 13),
                              ),
                            ],
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                          decoration: BoxDecoration(color: Colors.white24, borderRadius: BorderRadius.circular(20)),
                          child: Text(
                            (child?['status']?.toString() ?? 'ACTIVE').toUpperCase(),
                            style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w600),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 14),
                    const Divider(color: Colors.white24, height: 1),
                    const SizedBox(height: 12),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        _DetailChip(label: 'Admission #', value: child?['admission_no']?.toString() ?? '-'),
                        _DetailChip(label: 'Roll No', value: child?['roll_no']?.toString() ?? '-'),
                        _DetailChip(label: 'Blood Group', value: child?['blood_group']?.toString() ?? '-'),
                        _DetailChip(label: 'Biometric', value: child?['biometric_id']?.toString() ?? '-'),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          ),
          SliverPadding(
            padding: const EdgeInsets.all(16),
            sliver: SliverGrid(
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                crossAxisSpacing: 12,
                mainAxisSpacing: 12,
                childAspectRatio: 1.15,
              ),
              delegate: SliverChildBuilderDelegate(
                (context, i) {
                  final item = modules[i];
                  return InkWell(
                    borderRadius: BorderRadius.circular(16),
                    onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => item.page)),
                    child: Card(
                      elevation: 1,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          CircleAvatar(
                            radius: 26,
                            backgroundColor: item.color.withValues(alpha: 0.12),
                            child: Icon(item.icon, color: item.color, size: 28),
                          ),
                          const SizedBox(height: 10),
                          Text(item.title, style: const TextStyle(fontWeight: FontWeight.w600)),
                        ],
                      ),
                    ),
                  );
                },
                childCount: modules.length,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _DetailChip extends StatelessWidget {
  final String label;
  final String value;
  const _DetailChip({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(color: Colors.white60, fontSize: 10)),
        const SizedBox(height: 2),
        Text(value, style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.w600)),
      ],
    );
  }
}
