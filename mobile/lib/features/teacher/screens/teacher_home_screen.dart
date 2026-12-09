import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../auth/providers/auth_provider.dart';
import '../../shared/screens/module_screens.dart';

class TeacherHomeScreen extends ConsumerWidget {
  const TeacherHomeScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user!;
    final m = user.apiModules;
    final staff = user.staffDetail;
    final classAllotments = (staff?['class_allotments'] as List<dynamic>?) ?? const [];
    final firstClass = classAllotments.isNotEmpty ? classAllotments.first as Map<String, dynamic> : null;
    final allottedClassText = firstClass != null
        ? '${(firstClass['grade'] as Map?)?['name'] ?? ''} - ${(firstClass['section'] as Map?)?['name'] ?? ''}'
        : 'Not Allotted';

    final modules = <({String title, IconData icon, Color color, Widget page, bool enabled})>[
      (title: 'Mark Attendance', icon: Icons.how_to_reg, color: Colors.teal, page: const AttendanceScreen(), enabled: m.attendance),
      (title: 'Post Homework', icon: Icons.assignment, color: Colors.orange, page: const HomeworkScreen(), enabled: m.homework),
      (title: 'My Timetable', icon: Icons.calendar_view_week, color: Colors.blue, page: const TimetableScreen(), enabled: m.timetable),
      (title: 'Leave Approvals', icon: Icons.approval, color: Colors.redAccent, page: const LeavesScreen(), enabled: m.leave),
      (title: 'PTM Schedule', icon: Icons.groups, color: Colors.deepPurple, page: const PtmScreen(), enabled: m.ptm),
      (title: 'Circulars & Events', icon: Icons.campaign, color: Colors.indigo, page: const CircularsAndSchedulesScreen(), enabled: m.newsletter || m.event || m.holiday),
    ].where((item) => item.enabled).toList();

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(user.schoolName, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
            const Text('Staff & Teacher Portal', style: TextStyle(fontSize: 12, color: Colors.black54)),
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
                    colors: [Color(0xFF0F172A), Color(0xFF1E293B)],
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
                          child: Icon(Icons.badge, color: Colors.white, size: 28),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                user.name,
                                style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                              ),
                              Text(
                                staff?['designation']?.toString() ?? 'Teacher',
                                style: const TextStyle(color: Colors.white70, fontSize: 13),
                              ),
                            ],
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                          decoration: BoxDecoration(color: Colors.white24, borderRadius: BorderRadius.circular(20)),
                          child: Text(
                            staff?['employee_code']?.toString() ?? 'EMP',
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
                        _StaffChip(label: 'Department', value: staff?['department']?.toString() ?? '-'),
                        _StaffChip(label: 'Allotted Class', value: allottedClassText),
                        _StaffChip(label: 'Biometric', value: staff?['biometric_id']?.toString() ?? '-'),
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

class _StaffChip extends StatelessWidget {
  final String label;
  final String value;
  const _StaffChip({required this.label, required this.value});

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
