class ApiModulesModel {
  final bool attendance;
  final bool liveTracking;
  final bool fees;
  final bool timetable;
  final bool leave;
  final bool newsletter;
  final bool homework;
  final bool ptm;
  final bool event;
  final bool exam;
  final bool report;
  final bool dropLocation;
  final bool holiday;

  const ApiModulesModel({
    this.attendance = true,
    this.liveTracking = true,
    this.fees = true,
    this.timetable = true,
    this.leave = true,
    this.newsletter = true,
    this.homework = true,
    this.ptm = true,
    this.event = true,
    this.exam = true,
    this.report = true,
    this.dropLocation = true,
    this.holiday = true,
  });

  factory ApiModulesModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) return const ApiModulesModel();
    return ApiModulesModel(
      attendance: json['attendance'] == true || json['attendance'] == 1,
      liveTracking: json['live_tracking'] == true || json['live_tracking'] == 1,
      fees: json['fees'] == true || json['fees'] == 1,
      timetable: json['timetable'] == true || json['timetable'] == 1,
      leave: json['leave'] == true || json['leave'] == 1,
      newsletter: json['newsletter'] == true || json['newsletter'] == 1,
      homework: json['homework'] == true || json['homework'] == 1,
      ptm: json['ptm'] == true || json['ptm'] == 1,
      event: json['event'] == true || json['event'] == 1,
      exam: json['exam'] == true || json['exam'] == 1,
      report: json['report'] == true || json['report'] == 1,
      dropLocation: json['drop_location'] == true || json['drop_location'] == 1,
      holiday: json['holiday'] == true || json['holiday'] == 1,
    );
  }
}

class UserSession {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String userType;
  final int? schoolId;
  final String schoolName;
  final ApiModulesModel apiModules;
  final List<dynamic> children;
  final Map<String, dynamic>? staffDetail;

  const UserSession({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    required this.userType,
    this.schoolId,
    required this.schoolName,
    required this.apiModules,
    this.children = const [],
    this.staffDetail,
  });

  factory UserSession.fromJson(Map<String, dynamic> json) {
    return UserSession(
      id: json['id'] as int,
      name: json['name'] as String? ?? '',
      email: json['email'] as String? ?? '',
      phone: json['phone'] as String?,
      userType: json['user_type'] as String? ?? 'parent',
      schoolId: json['school_id'] as int?,
      schoolName: (json['school'] as Map<String, dynamic>?)?['name'] as String? ?? 'Kalam International School',
      apiModules: ApiModulesModel.fromJson(json['api_modules'] as Map<String, dynamic>?),
      children: (json['children'] as List<dynamic>?) ?? const [],
      staffDetail: json['staff_detail'] as Map<String, dynamic>?,
    );
  }

  bool get isTeacher => userType == 'teacher';
  bool get isParent => userType == 'parent';
}
