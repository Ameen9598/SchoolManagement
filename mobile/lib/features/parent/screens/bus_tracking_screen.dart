import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import '../../shared/providers/school_data_providers.dart';

class BusTrackingScreen extends ConsumerWidget {
  const BusTrackingScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final trackingAsync = ref.watch(busTrackingProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Live Bus GPS Tracking'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => ref.invalidate(busTrackingProvider),
          ),
        ],
      ),
      body: trackingAsync.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (err, _) => Center(child: Text('Error loading GPS: $err')),
        data: (data) {
          final gps = data['latest_gps'] as Map<String, dynamic>?;
          final vehicle = data['vehicle'] as Map<String, dynamic>?;
          final route = data['route'] as Map<String, dynamic>?;
          final drop = data['drop_location'] as Map<String, dynamic>?;

          final busLat = (gps?['latitude'] as num?)?.toDouble() ?? 30.2715;
          final busLng = (gps?['longitude'] as num?)?.toDouble() ?? -97.7380;
          final busPos = LatLng(busLat, busLng);

          final markers = <Marker>{
            Marker(
              markerId: const MarkerId('school_bus'),
              position: busPos,
              infoWindow: InfoWindow(
                title: vehicle?['vehicle_number']?.toString() ?? 'School Bus',
                snippet: 'Speed: ${gps?['speed_kmh'] ?? 0} km/h • ${gps?['geofence_status'] ?? 'active'}',
              ),
            ),
          };

          if (drop != null) {
            markers.add(
              Marker(
                markerId: const MarkerId('drop_location'),
                position: LatLng(
                  (drop['latitude'] as num).toDouble(),
                  (drop['longitude'] as num).toDouble(),
                ),
                icon: BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueAzure),
                infoWindow: InfoWindow(
                  title: 'Student Drop Stop',
                  snippet: drop['drop_address']?.toString(),
                ),
              ),
            );
          }

          return Column(
            children: [
              Expanded(
                child: GoogleMap(
                  initialCameraPosition: CameraPosition(target: busPos, zoom: 14),
                  markers: markers,
                  myLocationButtonEnabled: false,
                ),
              ),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(16),
                color: Colors.white,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      '${route?['name'] ?? 'Assigned Route'} (${vehicle?['vehicle_number'] ?? 'Bus'})',
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                    ),
                    const SizedBox(height: 4),
                    Text('Driver: ${vehicle?['driver_name'] ?? '-'} • ${vehicle?['driver_phone'] ?? ''}'),
                    const SizedBox(height: 4),
                    Text(
                      'Speed: ${gps?['speed_kmh'] ?? 0} km/h • Geofence: ${gps?['geofence_status'] ?? 'outside'}',
                      style: const TextStyle(color: Color(0xFF4F46E5), fontWeight: FontWeight.w600),
                    ),
                  ],
                ),
              ),
            ],
          );
        },
      ),
    );
  }
}
