import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:skeletonizer/skeletonizer.dart';
import '../providers/kategori_provider.dart';

import 'form_kategori_screen.dart';

class KategoriScreen extends ConsumerWidget {
  const KategoriScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final kategoriAsync = ref.watch(kategoriProvider);

    return Scaffold(
      body: kategoriAsync.when(
        data: (kategoris) {
          if (kategoris.isEmpty) {
            return const Center(child: Text('Belum ada data kategori'));
          }
          return RefreshIndicator(
            onRefresh: () async => ref.refresh(kategoriProvider),
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: kategoris.length,
              itemBuilder: (context, index) {
                final k = kategoris[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: Colors.blue.shade100,
                      child: Text(k.namaKategori[0].toUpperCase()),
                    ),
                    title: Text(k.namaKategori, style: const TextStyle(fontWeight: FontWeight.bold)),
                    subtitle: Text(k.deskripsi ?? '-'),
                    trailing: const Icon(Icons.chevron_right),
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => FormKategoriScreen(kategori: k)),
                      );
                    },
                  ),
                );
              },
            ),
          );
        },
        loading: () {
          // Menampilkan Skeleton saat loading
          return Skeletonizer(
            enabled: true,
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: 7, // fake count
              itemBuilder: (context, index) {
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: const CircleAvatar(),
                    title: const Text('Loading Title Skeleton'),
                    subtitle: const Text('Loading subtitle description...'),
                  ),
                );
              },
            ),
          );
        },
        error: (err, stack) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Text('Gagal memuat: $err'),
              ElevatedButton(
                onPressed: () => ref.refresh(kategoriProvider),
                child: const Text('Coba Lagi'),
              )
            ],
          ),
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => const FormKategoriScreen()),
          );
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}
