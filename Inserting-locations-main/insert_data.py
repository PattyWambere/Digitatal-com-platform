import json
import uuid
from datetime import datetime
from sqlalchemy import create_engine, Column, String, ForeignKey, DateTime
from sqlalchemy.orm import sessionmaker, relationship, declarative_base

Base = declarative_base()

# ✅ Replace with your Laravel DB credentials
engine = create_engine('mysql+pymysql://root:@localhost/laravel-final', echo=True)
Session = sessionmaker(bind=engine)
session = Session()

# ✅ Laravel-compatible Models (timestamps: created_at, updated_at)
class Province(Base):
    __tablename__ = 'provinces'
    id = Column(String(36), primary_key=True)
    province = Column(String(255), nullable=False, unique=True)
    created_at = Column(DateTime, nullable=False)
    updated_at = Column(DateTime, nullable=False)
    districts = relationship("District", back_populates="province")

class District(Base):
    __tablename__ = 'districts'
    id = Column(String(36), primary_key=True)
    district = Column(String(255), nullable=False)
    province_id = Column(String(36), ForeignKey('provinces.id'), nullable=False)
    created_at = Column(DateTime, nullable=False)
    updated_at = Column(DateTime, nullable=False)
    province = relationship("Province", back_populates="districts")
    sectors = relationship("Sector", back_populates="district")

class Sector(Base):
    __tablename__ = 'sectors'
    id = Column(String(36), primary_key=True)
    sector = Column(String(255), nullable=False)
    district_id = Column(String(36), ForeignKey('districts.id'), nullable=False)
    created_at = Column(DateTime, nullable=False)
    updated_at = Column(DateTime, nullable=False)
    district = relationship("District", back_populates="sectors")
    cells = relationship("Cell", back_populates="sector")

class Cell(Base):
    __tablename__ = 'cells'
    id = Column(String(36), primary_key=True)
    cell = Column(String(255), nullable=False)
    sector_id = Column(String(36), ForeignKey('sectors.id'), nullable=False)
    created_at = Column(DateTime, nullable=False)
    updated_at = Column(DateTime, nullable=False)
    sector = relationship("Sector", back_populates="cells")
    villages = relationship("Village", back_populates="cell")

class Village(Base):
    __tablename__ = 'villages'
    id = Column(String(36), primary_key=True)
    village = Column(String(255), nullable=False)
    cell_id = Column(String(36), ForeignKey('cells.id'), nullable=False)
    created_at = Column(DateTime, nullable=False)
    updated_at = Column(DateTime, nullable=False)
    cell = relationship("Cell", back_populates="villages")

# ✅ Load your JSON data
with open(r'C:\Users\Pattywrld\Documents\FINAL\Inserting-locations-main\data.json', encoding='utf-8') as f:
    data = json.load(f)

def insert_all(data):
    try:
        for province_name, districts in data.items():
            province = session.query(Province).filter_by(province=province_name).first()
            if not province:
                province = Province(
                    id=str(uuid.uuid4()),
                    province=province_name,
                    created_at=datetime.utcnow(),
                    updated_at=datetime.utcnow()
                )
                session.add(province)
                print(f"Inserted Province: {province_name}")

            for district_name, sectors in districts.items():
                district = session.query(District).filter_by(district=district_name, province_id=province.id).first()
                if not district:
                    district = District(
                        id=str(uuid.uuid4()),
                        district=district_name,
                        province_id=province.id,
                        created_at=datetime.utcnow(),
                        updated_at=datetime.utcnow()
                    )
                    session.add(district)
                    print(f"  Inserted District: {district_name}")

                for sector_name, cells in sectors.items():
                    sector = session.query(Sector).filter_by(sector=sector_name, district_id=district.id).first()
                    if not sector:
                        sector = Sector(
                            id=str(uuid.uuid4()),
                            sector=sector_name,
                            district_id=district.id,
                            created_at=datetime.utcnow(),
                            updated_at=datetime.utcnow()
                        )
                        session.add(sector)
                        print(f"    Inserted Sector: {sector_name}")

                    for cell_name, villages in cells.items():
                        cell = session.query(Cell).filter_by(cell=cell_name, sector_id=sector.id).first()
                        if not cell:
                            cell = Cell(
                                id=str(uuid.uuid4()),
                                cell=cell_name,
                                sector_id=sector.id,
                                created_at=datetime.utcnow(),
                                updated_at=datetime.utcnow()
                            )
                            session.add(cell)

                        for village_name in villages:
                            village = session.query(Village).filter_by(village=village_name, cell_id=cell.id).first()
                            if not village:
                                village = Village(
                                    id=str(uuid.uuid4()),
                                    village=village_name,
                                    cell_id=cell.id,
                                    created_at=datetime.utcnow(),
                                    updated_at=datetime.utcnow()
                                )
                                session.add(village)

                    print(f"      Prepared villages for sector: {sector_name}")
            session.commit()
            print(f"✅ Committed all data for province: {province_name}")
    except Exception as e:
        session.rollback()
        print(f"❌ Error occurred: {e}")
        raise
    finally:
        session.close()
        print("✅ All data inserted successfully into Laravel-created tables!")

# ✅ Run it
insert_all(data)
